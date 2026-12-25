<?php

declare(strict_types=1);

namespace Yu\NovaPoshtaGraphQl\Test\Unit\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\GraphQl\Model\Query\ContextExtensionInterface;
use Magento\GraphQl\Model\Query\ContextInterface;
use Magento\Store\Api\Data\StoreInterface;
use PHPUnit\Framework\TestCase;

abstract class ResolverTestCase extends TestCase
{
    protected function field(): Field
    {
        return $this->createMock(Field::class);
    }

    protected function info(): ResolveInfo
    {
        return $this->createMock(ResolveInfo::class);
    }

    protected function context(?int $customerId = null, int $storeId = 1): ContextInterface
    {
        $store = $this->createMock(StoreInterface::class);
        $store->method('getId')->willReturn($storeId);
        $extension = $this->createMock(ContextExtensionInterface::class);
        $extension->method('getStore')->willReturn($store);
        $context = $this->createMock(ContextInterface::class);
        $context->method('getUserId')->willReturn($customerId);
        $context->method('getExtensionAttributes')->willReturn($extension);

        return $context;
    }
}
