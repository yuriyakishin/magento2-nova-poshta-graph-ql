<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Yu\NovaPoshta\Api\StreetSearchInterface;
use Yu\NovaPoshtaGraphQl\Model\DataFormatter;

class Streets implements ResolverInterface
{
    public function __construct(
        private readonly StreetSearchInterface $streetSearch,
        private readonly DataFormatter $formatter,
    ) {
    }

    /**
     * Streets of the city for courier delivery.
     *
     * @param Field $field
     * @param mixed $context
     * @param ResolveInfo $info
     * @param array|null $value
     * @param array|null $args
     * @return array
     */
    public function resolve(Field $field, $context, ResolveInfo $info, ?array $value = null, ?array $args = null)
    {
        $streets = $this->streetSearch->search(
            (string)($args['city_ref'] ?? ''),
            (string)($args['query'] ?? ''),
            (int)($args['limit'] ?? 20)
        );

        return array_map([$this->formatter, 'street'], $streets);
    }
}
