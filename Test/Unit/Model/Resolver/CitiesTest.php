<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Test\Unit\Model\Resolver;

use Yu\NovaPoshta\Api\CitySearchInterface;
use Yu\NovaPoshta\Api\Data\CityInterface;
use Yu\NovaPoshtaGraphQl\Model\DataFormatter;
use Yu\NovaPoshtaGraphQl\Model\Resolver\Cities;

class CitiesTest extends ResolverTestCase
{
    public function testFoundCitiesBecomeTheGraphQlType(): void
    {
        $city = $this->createMock(CityInterface::class);
        $city->method('getRef')->willReturn('city-ref');
        $city->method('getName')->willReturn('Name');
        $city->method('getWarehouseCount')->willReturn(3);
        $search = $this->createMock(CitySearchInterface::class);
        $search->expects($this->once())->method('search')->with('Na', 5)->willReturn([$city]);

        $result = (new Cities($search, new DataFormatter()))
            ->resolve($this->field(), $this->context(), $this->info(), null, ['query' => 'Na', 'limit' => 5]);

        $this->assertSame(
            [['ref' => 'city-ref', 'name' => 'Name', 'type' => null, 'area' => null, 'warehouse_count' => 3]],
            $result
        );
    }
}
