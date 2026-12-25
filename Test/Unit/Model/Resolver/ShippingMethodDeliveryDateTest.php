<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Test\Unit\Model\Resolver;

use Yu\NovaPoshtaGraphQl\Model\Resolver\ShippingMethodDeliveryDate;

class ShippingMethodDeliveryDateTest extends ResolverTestCase
{
    /**
     * @dataProvider valueProvider
     */
    public function testDateOfTheMethod(array $value, ?string $expected): void
    {
        $this->assertSame(
            $expected,
            (new ShippingMethodDeliveryDate())->resolve($this->field(), $this->context(), $this->info(), $value)
        );
    }

    public static function valueProvider(): array
    {
        return [
            'flattened' => [['carrier_code' => 'novaposhta', 'novaposhta_delivery_date' => '2030-01-02'], '2030-01-02'],
            'nested' => [
                [
                    'carrier_code' => 'novaposhta',
                    'extension_attributes' => ['novaposhta_delivery_date' => '2030-01-03'],
                ],
                '2030-01-03',
            ],
            'empty' => [['carrier_code' => 'novaposhta', 'novaposhta_delivery_date' => ''], null],
            'missing' => [['carrier_code' => 'novaposhta'], null],
            'other carrier' => [['carrier_code' => 'flatrate', 'novaposhta_delivery_date' => '2030-01-02'], null],
        ];
    }
}
