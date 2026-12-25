# Нова Пошта GraphQL для Magento 2

GraphQL для [модуля доставки Новою Поштою](https://github.com/yuriyakishin/novaposhta): пошук міст, вулиць
і відділень, вибір покупця в кошику, статус ТТН у замовленнях. Для headless- і PWA-вітрин.

## Можливості

- Запити `novaPoshtaCities`, `novaPoshtaStreets`, `novaPoshtaWarehouses` для підказок при оформленні.
- Мутація `setNovaPoshtaDelivery`: зберігає в кошику відділення, поштомат або адресу для кур'єра.
- Поля `nova_poshta_service_type` і `nova_poshta_delivery_date` у `AvailableShippingMethod`.
- Поле `nova_poshta` у `ShippingCartAddress` (збережений вибір) і в `CustomerOrder` (вибір і ТТН) — тож воно
  працює в `customer.orders`, `guestOrder` і `guestOrderByToken`.

## Вимоги

- Magento Open Source / Adobe Commerce 2.4.6 або новіша
- PHP 8.1 або новіший
- `yu-dev/module-nova-poshta` 2.0.5 або новіший

## Встановлення

```bash
composer require yu-dev/module-nova-poshta-graph-ql
bin/magento module:enable Yu_NovaPoshtaGraphQl
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento cache:flush
```

## Оформлення замовлення

1. Задайте адресу доставки як зазвичай (`setShippingAddressesOnCart`, країна `UA`, назва міста).
2. Прочитайте `available_shipping_methods`: у способів Нової Пошти заповнено `nova_poshta_service_type`.
3. Дайте покупцю обрати місто через `novaPoshtaCities`, потім відділення через `novaPoshtaWarehouses`
   або вулицю через `novaPoshtaStreets`.
4. Збережіть вибір через `setNovaPoshtaDelivery`, потім викличте `setShippingMethodsOnCart`.
5. Накладений платіж — спосіб оплати `novaposhta_cod`: задайте його через `setPaymentMethodOnCart`, і `cart.prices`
   покаже суму без доставки — її покупець платить Новій Пошті при отриманні.

```graphql
query {
  novaPoshtaCities(query: "Оде", limit: 5) { ref name area warehouse_count }
}
```

```graphql
query {
  novaPoshtaWarehouses(
    cart_id: "MASKED_CART_ID"
    city_ref: "CITY_REF"
    service_type: "WarehouseWarehouse"
    query: "12"
  ) { ref number category name address max_weight schedule }
}
```

```graphql
mutation {
  setNovaPoshtaDelivery(input: {
    cart_id: "MASKED_CART_ID"
    service_type: "WarehouseWarehouse"
    city_ref: "CITY_REF"
    warehouse_ref: "WAREHOUSE_REF"
  }) {
    cart {
      shipping_addresses {
        street
        nova_poshta { service_type warehouse_name }
      }
    }
  }
}
```

Для кур'єрської доставки замість `warehouse_ref` передайте `street_name`, `house`, за потреби `flat`, а якщо вулицю
обрано зі списку — ще й `street_ref`.

```graphql
query {
  customer {
    orders(pageSize: 5) {
      items {
        number
        nova_poshta {
          delivery { service_type warehouse_name street_name house }
          waybills { number status_text estimated_delivery_date is_final }
        }
      }
    }
  }
}
```

## Примітки

- Пошукові запити не кешуються GraphQL: відділення залежать від кошика, а довідник оновлюється щоночі.
- Пошук міст і вулиць із запитом, коротшим за два символи, повертає порожній список; `limit` — не більше 50.
- Помилки `setNovaPoshtaDelivery` мають категорію `graphql-input` і текст для покупця.
- ТТН показуються лише номером і статусом; Ref, вартість і сума накладеного платежу лишаються в адмінці.

## Автор

Yuriy Akishin:
- 📧 Email: yuriy.akishin@gmail.com
- 💼 LinkedIn: https://www.linkedin.com/in/yuriyakishin/
- 💻 GitHub: https://github.com/yuriyakishin
- 🌐 Сайт: https://yu.net.ua/

## Ліцензія

[MIT](LICENSE)
