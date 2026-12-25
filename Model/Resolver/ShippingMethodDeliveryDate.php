<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Yu\NovaPoshta\Model\Carrier;

class ShippingMethodDeliveryDate implements ResolverInterface
{
    // the core flattens the extension attributes of the shipping method into the parent value
    private const KEY = 'novaposhta_delivery_date';

    /**
     * Estimated delivery date of a Nova Poshta shipping method.
     *
     * @param Field $field
     * @param mixed $context
     * @param ResolveInfo $info
     * @param array|null $value
     * @param array|null $args
     * @return string|null
     */
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null)
    {
        if (($value['carrier_code'] ?? null) !== Carrier::CODE) {
            return null;
        }
        $date = $value[self::KEY] ?? $value['extension_attributes'][self::KEY] ?? null;

        return $date === null || $date === '' ? null : (string)$date;
    }
}
