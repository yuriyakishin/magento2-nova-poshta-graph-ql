<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Test\Unit\Model\Resolver;

use Yu\NovaPoshta\Api\Data\StreetInterface;
use Yu\NovaPoshta\Api\StreetSearchInterface;
use Yu\NovaPoshtaGraphQl\Model\DataFormatter;
use Yu\NovaPoshtaGraphQl\Model\Resolver\Streets;

class StreetsTest extends ResolverTestCase
{
    public function testFoundStreetsBecomeTheGraphQlType(): void
    {
        $street = $this->createMock(StreetInterface::class);
        $street->method('getRef')->willReturn('street-ref');
        $street->method('getName')->willReturn('Name');
        $search = $this->createMock(StreetSearchInterface::class);
        $search->expects($this->once())->method('search')->with('city-ref', 'Na', 20)->willReturn([$street]);

        $result = (new Streets($search, new DataFormatter()))
            ->resolve($this->field(), $this->context(), $this->info(), null, [
                'city_ref' => 'city-ref',
                'query' => 'Na',
            ]);

        $this->assertSame([['ref' => 'street-ref', 'name' => 'Name', 'type' => null]], $result);
    }
}
