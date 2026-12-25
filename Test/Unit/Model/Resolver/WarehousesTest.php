<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Test\Unit\Model\Resolver;

use Magento\Framework\GraphQl\Exception\GraphQlAuthorizationException;
use Magento\Quote\Model\Quote;
use Magento\QuoteGraphQl\Model\Cart\GetCartForUser;
use Yu\NovaPoshta\Api\CartWarehouseSearchInterface;
use Yu\NovaPoshtaGraphQl\Model\DataFormatter;
use Yu\NovaPoshtaGraphQl\Model\Resolver\Warehouses;

class WarehousesTest extends ResolverTestCase
{
    public function testSearchRunsOnTheCartOfTheCaller(): void
    {
        $cart = $this->createMock(Quote::class);
        $cart->method('getId')->willReturn(77);
        $getCartForUser = $this->createMock(GetCartForUser::class);
        $getCartForUser->expects($this->once())->method('execute')->with('masked', 5, 3)->willReturn($cart);
        $search = $this->createMock(CartWarehouseSearchInterface::class);
        $search->expects($this->once())->method('search')
            ->with(77, 'city-ref', 'WarehouseWarehouse', null, 50)
            ->willReturn([]);

        $result = (new Warehouses($getCartForUser, $search, new DataFormatter()))
            ->resolve($this->field(), $this->context(5, 3), $this->info(), null, [
                'cart_id' => 'masked',
                'city_ref' => 'city-ref',
                'service_type' => 'WarehouseWarehouse',
            ]);

        $this->assertSame([], $result);
    }

    public function testForeignCartIsNotSearched(): void
    {
        $getCartForUser = $this->createMock(GetCartForUser::class);
        $getCartForUser->method('execute')
            ->willThrowException(new GraphQlAuthorizationException(__('Not your cart.')));
        $search = $this->createMock(CartWarehouseSearchInterface::class);
        $search->expects($this->never())->method('search');
        $this->expectException(GraphQlAuthorizationException::class);

        (new Warehouses($getCartForUser, $search, new DataFormatter()))
            ->resolve($this->field(), $this->context(), $this->info(), null, ['cart_id' => 'masked']);
    }
}
