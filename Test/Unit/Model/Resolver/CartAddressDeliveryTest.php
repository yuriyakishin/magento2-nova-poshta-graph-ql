<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Test\Unit\Model\Resolver;

use Magento\Quote\Model\Quote\Address;
use Yu\NovaPoshta\Api\CartDeliveryManagementInterface;
use Yu\NovaPoshta\Model\Data\Delivery;
use Yu\NovaPoshtaGraphQl\Model\DataFormatter;
use Yu\NovaPoshtaGraphQl\Model\Resolver\CartAddressDelivery;

class CartAddressDeliveryTest extends ResolverTestCase
{
    public function testStoredChoiceOfTheCart(): void
    {
        $management = $this->createMock(CartDeliveryManagementInterface::class);
        $management->method('get')->with(77)->willReturn(new Delivery(['warehouse_ref' => 'point']));
        $address = $this->address(77);

        $result = (new CartAddressDelivery($management, new DataFormatter()))
            ->resolve($this->field(), $this->context(), $this->info(), ['model' => $address]);

        $this->assertSame('point', $result['warehouse_ref']);
        $this->assertNull($result['service_type']);
    }

    public function testAddressWithoutCartGivesNothing(): void
    {
        $management = $this->createMock(CartDeliveryManagementInterface::class);
        $management->expects($this->never())->method('get');

        $resolver = new CartAddressDelivery($management, new DataFormatter());

        $this->assertNull($resolver->resolve($this->field(), $this->context(), $this->info(), []));
        $this->assertNull($resolver->resolve(
            $this->field(),
            $this->context(),
            $this->info(),
            ['model' => $this->address(null)]
        ));
    }

    public function testCartWithoutChoiceGivesNothing(): void
    {
        $management = $this->createMock(CartDeliveryManagementInterface::class);
        $management->method('get')->willReturn(null);
        $address = $this->address(77);

        $this->assertNull((new CartAddressDelivery($management, new DataFormatter()))
            ->resolve($this->field(), $this->context(), $this->info(), ['model' => $address]));
    }

    private function address(?int $quoteId): Address
    {
        $address = $this->getMockBuilder(Address::class)->disableOriginalConstructor()->onlyMethods([])->getMock();
        $address->setData('quote_id', $quoteId === null ? null : (string)$quoteId);

        return $address;
    }
}
