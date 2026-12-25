<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Model\Resolver;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\QuoteGraphQl\Model\Cart\GetCartForUser;
use Yu\NovaPoshta\Api\CartWarehouseSearchInterface;
use Yu\NovaPoshtaGraphQl\Model\DataFormatter;

class Warehouses implements ResolverInterface
{
    public function __construct(
        private readonly GetCartForUser $getCartForUser,
        private readonly CartWarehouseSearchInterface $warehouseSearch,
        private readonly DataFormatter $formatter,
    ) {
    }

    /**
     * Points of the city that take the parcel of the caller's cart.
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
        // checks that the cart belongs to the caller
        $cart = $this->getCartForUser->execute(
            (string)($args['cart_id'] ?? ''),
            $context->getUserId(),
            (int)$context->getExtensionAttributes()->getStore()->getId()
        );
        $query = isset($args['query']) ? (string)$args['query'] : null;
        $warehouses = $this->warehouseSearch->search(
            (int)$cart->getId(),
            (string)($args['city_ref'] ?? ''),
            (string)($args['service_type'] ?? ''),
            $query,
            (int)($args['limit'] ?? 50)
        );

        return array_map([$this->formatter, 'warehouse'], $warehouses);
    }
}
