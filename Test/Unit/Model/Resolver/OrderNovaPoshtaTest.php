<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Test\Unit\Model\Resolver;

use Magento\Sales\Model\Order;
use PHPUnit\Framework\MockObject\MockObject;
use Yu\NovaPoshta\Api\Data\InternetDocumentInterface;
use Yu\NovaPoshta\Api\InternetDocumentRepositoryInterface;
use Yu\NovaPoshta\Api\OrderDeliveryReaderInterface;
use Yu\NovaPoshta\Model\Data\Delivery;
use Yu\NovaPoshtaGraphQl\Model\DataFormatter;
use Yu\NovaPoshtaGraphQl\Model\Resolver\OrderNovaPoshta;

class OrderNovaPoshtaTest extends ResolverTestCase
{
    private OrderDeliveryReaderInterface&MockObject $deliveryReader;
    private InternetDocumentRepositoryInterface&MockObject $documentRepository;
    private OrderNovaPoshta $resolver;

    protected function setUp(): void
    {
        $this->deliveryReader = $this->createMock(OrderDeliveryReaderInterface::class);
        $this->documentRepository = $this->createMock(InternetDocumentRepositoryInterface::class);
        $this->resolver = new OrderNovaPoshta($this->deliveryReader, $this->documentRepository, new DataFormatter());
    }

    public function testOrderWithoutChoiceAndWaybillsGivesNothing(): void
    {
        $this->deliveryReader->method('read')->willReturn(null);
        $this->documentRepository->method('getByOrderId')->willReturn([]);

        $this->assertNull($this->resolve($this->order()));
    }

    public function testValueWithoutOrderGivesNothing(): void
    {
        $this->assertNull($this->resolver->resolve($this->field(), $this->context(), $this->info(), []));
    }

    public function testWaybillsShowOnlyWhatTheCustomerMaySee(): void
    {
        $this->deliveryReader->method('read')->willReturn(new Delivery([
            'service_type' => 'WarehouseWarehouse',
            'warehouse_name' => 'Відділення №1',
        ]));
        $document = $this->createMock(InternetDocumentInterface::class);
        $document->method('getNumber')->willReturn('20450000000001');
        $document->method('getStatusCode')->willReturn(7);
        $document->method('getStatusText')->willReturn('Прибув у відділення');
        $document->method('isFinal')->willReturn(false);
        $document->method('getRef')->willReturn('secret-ref');
        $document->method('getCost')->willReturn(70.0);
        $this->documentRepository->method('getByOrderId')->with(9)->willReturn([$document]);

        $result = $this->resolve($this->order());

        $this->assertSame('Відділення №1', $result['delivery']['warehouse_name']);
        $this->assertSame([
            'number' => '20450000000001',
            'status_code' => 7,
            'status_text' => 'Прибув у відділення',
            'status_updated_at' => null,
            'estimated_delivery_date' => null,
            'is_final' => false,
        ], $result['waybills'][0]);
    }

    public function testOrderOfAnotherCarrierHidesTheStoredChoice(): void
    {
        $this->deliveryReader->expects($this->never())->method('read');
        $this->documentRepository->expects($this->never())->method('getByOrderId');

        $this->assertNull($this->resolve($this->order('flatrate_flatrate')));
    }

    private function resolve(Order $order): ?array
    {
        return $this->resolver->resolve($this->field(), $this->context(), $this->info(), ['model' => $order]);
    }

    private function order(string $shippingMethod = 'novaposhta_novaposhta_to_warehouse'): Order&MockObject
    {
        $order = $this->createMock(Order::class);
        $order->method('getEntityId')->willReturn(9);
        $order->method('getShippingMethod')->willReturn($shippingMethod);

        return $order;
    }
}
