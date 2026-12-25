<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Sales\Model\Order;
use Yu\NovaPoshta\Api\InternetDocumentRepositoryInterface;
use Yu\NovaPoshta\Api\OrderDeliveryReaderInterface;
use Yu\NovaPoshta\Model\Carrier;
use Yu\NovaPoshtaGraphQl\Model\DataFormatter;

class OrderNovaPoshta implements ResolverInterface
{
    public function __construct(
        private readonly OrderDeliveryReaderInterface $deliveryReader,
        private readonly InternetDocumentRepositoryInterface $documentRepository,
        private readonly DataFormatter $formatter,
    ) {
    }

    /**
     * Choice and waybills of an order shipped by Nova Poshta.
     *
     * @param Field $field
     * @param mixed $context
     * @param ResolveInfo $info
     * @param array|null $value
     * @param array|null $args
     * @return array|null
     */
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null)
    {
        $order = $value['model'] ?? null;
        // the choice stays in the address when the order is shipped by another carrier
        if (!$order instanceof Order
            || !str_starts_with((string)$order->getShippingMethod(), Carrier::CODE . '_')
        ) {
            return null;
        }
        $delivery = $this->deliveryReader->read($order);
        $documents = $this->documentRepository->getByOrderId((int)$order->getEntityId());
        if ($delivery === null && $documents === []) {
            return null;
        }

        return [
            'delivery' => $delivery === null ? null : $this->formatter->delivery($delivery),
            'waybills' => array_map([$this->formatter, 'waybill'], $documents),
        ];
    }
}
