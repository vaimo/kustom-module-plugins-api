<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Test\Unit\Model\Update;

use Klarna\Base\Test\Unit\Mock\MockFactory;
use Klarna\Base\Test\Unit\Mock\TestObjectFactory;
use Klarna\PluginsApi\Model\Update\Container;
use Klarna\PluginsApi\Model\Update\Validator;
use PHPUnit\Framework\TestCase;

/**
 * @coversDefaultClass \Klarna\PluginsApi\Model\Update\Validator
 */
class ValidatorTest extends TestCase
{
    /**
     * @var Validator
     */
    private Validator $validator;
    /**
     * @var array
     */
    private array $dependencyMocks;
    /**
     * @var Container
     */
    private Container $container;

    public function testIsPspMerchantNoItemsFoundImpliesReturningFalse(): void
    {
        $this->dependencyMocks['contentGenerator']->method('get')
            ->with('default', 0)
            ->willReturn([]);

        static::assertFalse($this->validator->isPspMerchant('default', 0));
    }

    public function testIsPspMerchantItemsFoundForInitialLevelButNoPspFlagImpliesReturningFalse(): void
    {
        $this->container->method('isPspMerchant')
            ->willReturn(false);
        $this->dependencyMocks['contentGenerator']->method('get')
            ->with('default', 0)
            ->willReturn([$this->container]);

        static::assertFalse($this->validator->isPspMerchant('default', 0));
    }

    public function testIsPspMerchantItemsFoundForInitialLevelAndPspFlagImpliesReturningFalse(): void
    {
        $this->container->method('isPspMerchant')
            ->willReturn(true);
        $this->dependencyMocks['contentGenerator']->method('get')
            ->with('default', 0)
            ->willReturn([$this->container]);

        static::assertTrue($this->validator->isPspMerchant('default', 0));
    }

    public function testIsPspMerchantNoItemsFoundForWebsiteAndDefaultLevelImpliesReturningFalse(): void
    {
        $this->dependencyMocks['contentGenerator']->method('get')
            ->willReturnCallback(fn($scope, $storeId) =>
                match([$scope, $storeId]) {
                    ['websites', 1] => [],
                    ['default', 0] => []
                }
            );

        static::assertFalse($this->validator->isPspMerchant('websites', 1));
    }

    public function testIsPspMerchantNoItemFoundForWebsiteLevelButForDefaultLevelButPspFlagIsFalseImpliesReturningFalse(): void
    {
        $this->container->method('isPspMerchant')
            ->willReturn(false);

        $this->dependencyMocks['contentGenerator']->method('get')
            ->willReturnCallback(fn($scope, $storeId) =>
                match([$scope, $storeId]) {
                    ['websites', 1] => [],
                    ['default', 0] => [$this->container]
                }
            );

        static::assertFalse($this->validator->isPspMerchant('websites', 1));
    }

    public function testIsPspMerchantNoItemFoundForWebsiteLevelButForDefaultLevelAndPspFlagIsTrueImpliesReturningFalse(): void
    {
        $this->container->method('isPspMerchant')
            ->willReturn(true);

        $this->dependencyMocks['contentGenerator']->method('get')
            ->willReturnCallback(fn($scope, $storeId) =>
                match([$scope, $storeId]) {
                    ['websites', 1] => [],
                    ['default', 0] => [$this->container]
                }
            );

        static::assertTrue($this->validator->isPspMerchant('websites', 1));
    }

    protected function setUp(): void
    {
        $mockFactory = new MockFactory($this);
        $objectFactory = new TestObjectFactory($mockFactory);

        $this->validator = $objectFactory->create(Validator::class);
        $this->dependencyMocks = $objectFactory->getDependencyMocks();

        $this->container = $mockFactory->create(Container::class);
    }
}