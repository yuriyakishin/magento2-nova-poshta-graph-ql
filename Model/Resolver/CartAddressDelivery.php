<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Quote\Model\Quote\Address;
use Yu\NovaPoshta\Api\CartDeliveryManagementInterface;
use Yu\NovaPoshtaGraphQl\Model\DataFormatter;

class CartAddressDelivery implements ResolverInterface
{
    public function __construct(
        private readonly CartDeliveryManagementInterface $deliveryManagement,
        private readonly DataFormatter $formatter,
    ) {
    }

    /**
     * The choice stored in the cart shipping address.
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
        $address = $value['model'] ?? null;
        if (!$address instanceof Address || !$address->getQuoteId()) {
            return null;
        }
        $delivery = $this->deliveryManagement->get((int)$address->getQuoteId());

        return $delivery === null ? null : $this->formatter->delivery($delivery);
    }
}
