<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Model\Resolver;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Exception\GraphQlNoSuchEntityException;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\QuoteGraphQl\Model\Cart\CheckCartCheckoutAllowance;
use Magento\QuoteGraphQl\Model\Cart\GetCartForUser;
use Yu\NovaPoshta\Api\CartDeliveryManagementInterface;
use Yu\NovaPoshta\Api\Data\DeliveryInterface;
use Yu\NovaPoshta\Api\Data\DeliveryInterfaceFactory;

class SetDelivery implements ResolverInterface
{
    public function __construct(
        private readonly GetCartForUser $getCartForUser,
        private readonly CheckCartCheckoutAllowance $checkCartCheckoutAllowance,
        private readonly CartDeliveryManagementInterface $deliveryManagement,
        private readonly DeliveryInterfaceFactory $deliveryFactory,
    ) {
    }

    /**
     * Stores the choice in the shipping address of the caller's cart.
     *
     * @param Field $field
     * @param mixed $context
     * @param ResolveInfo $info
     * @param array|null $value
     * @param array|null $args
     * @return array
     * @throws LocalizedException
     */
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null)
    {
        $input = (array)($args['input'] ?? []);
        if (empty($input['cart_id'])) {
            throw new GraphQlInputException(__('Required parameter "cart_id" is missing'));
        }
        $storeId = (int)$context->getExtensionAttributes()->getStore()->getId();
        $cart = $this->getCartForUser->execute((string)$input['cart_id'], $context->getUserId(), $storeId);
        $this->checkCartCheckoutAllowance->execute($cart);
        // without an address the choice is stored, but the returned cart cannot show it
        if (!$cart->getShippingAddress()->getCountryId()) {
            throw new GraphQlInputException(__('The shipping address is missing. Set the address and try again.'));
        }

        try {
            $this->deliveryManagement->set((int)$cart->getId(), $this->createDelivery($input));
        } catch (NoSuchEntityException $e) {
            throw new GraphQlNoSuchEntityException(__($e->getMessage()), $e);
        } catch (LocalizedException $e) {
            throw new GraphQlInputException(__($e->getMessage()), $e);
        }

        return [
            'cart' => [
                'model' => $this->getCartForUser->execute((string)$input['cart_id'], $context->getUserId(), $storeId),
            ],
        ];
    }

    /**
     * The mutation input as a delivery choice.
     *
     * @param array $input
     * @return DeliveryInterface
     */
    private function createDelivery(array $input): DeliveryInterface
    {
        $text = static fn(string $key): ?string => isset($input[$key]) ? (string)$input[$key] : null;

        return $this->deliveryFactory->create()
            ->setServiceType($text('service_type'))
            ->setCityRef($text('city_ref'))
            ->setWarehouseRef($text('warehouse_ref'))
            ->setStreetRef($text('street_ref'))
            ->setStreetName($text('street_name'))
            ->setHouse($text('house'))
            ->setFlat($text('flat'));
    }
}
