<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Test\Unit\Model\Resolver;

use Yu\NovaPoshtaGraphQl\Model\Resolver\ShippingMethodServiceType;

class ShippingMethodServiceTypeTest extends ResolverTestCase
{
    /**
     * @dataProvider methodProvider
     */
    public function testServiceTypeOfTheMethod(string $carrier, string $method, ?string $expected): void
    {
        $value = ['carrier_code' => $carrier, 'method_code' => $method];

        $this->assertSame(
            $expected,
            (new ShippingMethodServiceType())->resolve($this->field(), $this->context(), $this->info(), $value)
        );
    }

    public static function methodProvider(): array
    {
        return [
            'branch' => ['novaposhta', 'novaposhta_to_warehouse', 'WarehouseWarehouse'],
            'parcel locker' => ['novaposhta', 'novaposhta_to_postomat', 'WarehousePostomat'],
            'courier' => ['novaposhta', 'novaposhta_to_door', 'WarehouseDoors'],
            'unknown method' => ['novaposhta', 'novaposhta_to_moon', null],
            'other carrier' => ['flatrate', 'novaposhta_to_warehouse', null],
        ];
    }
}
