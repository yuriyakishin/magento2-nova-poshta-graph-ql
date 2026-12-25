<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Test\Unit\Model\Resolver;

use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Exception\GraphQlNoSuchEntityException;
use Magento\Quote\Model\Quote;
use Magento\Quote\Model\Quote\Address;
use Magento\QuoteGraphQl\Model\Cart\CheckCartCheckoutAllowance;
use Magento\QuoteGraphQl\Model\Cart\GetCartForUser;
use PHPUnit\Framework\MockObject\MockObject;
use Yu\NovaPoshta\Api\CartDeliveryManagementInterface;
use Yu\NovaPoshta\Api\Data\DeliveryInterface;
use Yu\NovaPoshta\Api\Data\DeliveryInterfaceFactory;
use Yu\NovaPoshta\Model\Data\Delivery;
use Yu\NovaPoshtaGraphQl\Model\Resolver\SetDelivery;

class SetDeliveryTest extends ResolverTestCase
{
    private GetCartForUser&MockObject $getCartForUser;
    private CartDeliveryManagementInterface&MockObject $deliveryManagement;
    private Quote&MockObject $cart;
    private Address $address;
    private SetDelivery $resolver;

    protected function setUp(): void
    {
        $this->cart = $this->createMock(Quote::class);
        $this->cart->method('getId')->willReturn(77);
        $this->address = $this->getMockBuilder(Address::class)
            ->disableOriginalConstructor()
            ->onlyMethods([])
            ->getMock();
        $this->address->setData('country_id', 'UA');
        $this->cart->method('getShippingAddress')->willReturn($this->address);
        $this->getCartForUser = $this->createMock(GetCartForUser::class);
        $this->getCartForUser->method('execute')->willReturn($this->cart);
        $this->deliveryManagement = $this->createMock(CartDeliveryManagementInterface::class);
        $factory = $this->createMock(DeliveryInterfaceFactory::class);
        $factory->method('create')->willReturnCallback(static fn (): Delivery => new Delivery());

        $this->resolver = new SetDelivery(
            $this->getCartForUser,
            $this->createMock(CheckCartCheckoutAllowance::class),
            $this->deliveryManagement,
            $factory
        );
    }

    public function testCartIdIsRequired(): void
    {
        $this->expectException(GraphQlInputException::class);

        $this->resolver->resolve($this->field(), $this->context(), $this->info(), null, ['input' => []]);
    }

    public function testInputReachesTheCartOfTheCaller(): void
    {
        $this->getCartForUser->expects($this->exactly(2))->method('execute')->with('masked', 5, 3);
        $this->deliveryManagement->expects($this->once())->method('set')
            ->with(77, $this->callback(static function (DeliveryInterface $delivery): bool {
                return $delivery->getServiceType() === 'WarehouseDoors'
                    && $delivery->getCityRef() === 'city'
                    && $delivery->getWarehouseRef() === null
                    && $delivery->getStreetRef() === 'street'
                    && $delivery->getStreetName() === 'вул. Нова'
                    && $delivery->getHouse() === '1'
                    && $delivery->getFlat() === '2';
            }));

        $result = $this->resolver->resolve($this->field(), $this->context(5, 3), $this->info(), null, ['input' => [
            'cart_id' => 'masked',
            'service_type' => 'WarehouseDoors',
            'city_ref' => 'city',
            'street_ref' => 'street',
            'street_name' => 'вул. Нова',
            'house' => '1',
            'flat' => '2',
        ]]);

        $this->assertSame(['cart' => ['model' => $this->cart]], $result);
    }

    public function testCustomerMessageIsKept(): void
    {
        $this->deliveryManagement->method('set')
            ->willThrowException(new InputException(__('Choose a Nova Poshta point from the list for this city.')));
        $this->expectException(GraphQlInputException::class);
        $this->expectExceptionMessage('Choose a Nova Poshta point from the list for this city.');

        $this->resolver->resolve($this->field(), $this->context(), $this->info(), null, ['input' => [
            'cart_id' => 'masked',
            'service_type' => 'WarehouseWarehouse',
            'city_ref' => 'city',
        ]]);
    }

    public function testShippingAddressMustBeSetFirst(): void
    {
        $this->address->setData('country_id', null);
        $this->deliveryManagement->expects($this->never())->method('set');
        $this->expectException(GraphQlInputException::class);
        $this->expectExceptionMessage('The shipping address is missing. Set the address and try again.');

        $this->resolver->resolve($this->field(), $this->context(), $this->info(), null, ['input' => [
            'cart_id' => 'masked',
        ]]);
    }

    /**
     * @dataProvider serviceErrorProvider
     */
    public function testServiceErrorsReachTheClient(LocalizedException $error, string $expected): void
    {
        $this->deliveryManagement->method('set')->willThrowException($error);
        $this->expectException($expected);
        $this->expectExceptionMessage($error->getMessage());

        $this->resolver->resolve($this->field(), $this->context(), $this->info(), null, ['input' => [
            'cart_id' => 'masked',
        ]]);
    }

    public static function serviceErrorProvider(): array
    {
        return [
            'missing entity' => [
                new NoSuchEntityException(__('No such address.')),
                GraphQlNoSuchEntityException::class,
            ],
            'other error' => [new LocalizedException(__('The cart could not be saved.')), GraphQlInputException::class],
        ];
    }
}
