<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Yu\NovaPoshta\Api\CitySearchInterface;
use Yu\NovaPoshtaGraphQl\Model\DataFormatter;

class Cities implements ResolverInterface
{
    public function __construct(
        private readonly CitySearchInterface $citySearch,
        private readonly DataFormatter $formatter,
    ) {
    }

    /**
     * Cities for the typed beginning of a name.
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
        $cities = $this->citySearch->search((string)($args['query'] ?? ''), (int)($args['limit'] ?? 20));

        return array_map([$this->formatter, 'city'], $cities);
    }
}
