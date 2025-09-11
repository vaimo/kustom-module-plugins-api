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
use PHPUnit\Framework\TestCase;

/**
 * @coversDefaultClass \Klarna\PluginsApi\Model\Update\Container
 */
class ContainerTest extends TestCase
{
    /**
     * @var Container
     */
    private Container $container;
    /**
     * @var array
     */
    private array $dependencyMocks;

    public function testIsPspMerchantNoFeatureDataExistsImpliesReturningFalse(): void
    {
        static::assertFalse($this->container->isPspMerchant());
    }

    public function testIsPspMerchantKpKeyDoesNotExistImpliesReturningFalse(): void
    {
        $this->container->setFeatures([['feature_key' => 'not_kp_key', 'availability' => 'AVAILABLE']]);
        static::assertTrue($this->container->isPspMerchant());
    }

    public function testIsPspMerchantKpKeyDoesExistAndHasValueAvailableImpliesReturningFalse(): void
    {
        $this->container->setFeatures([['feature_key' => 'platform-plugin-payments:payments', 'availability' => 'AVAILABLE']]);
        static::assertFalse($this->container->isPspMerchant());
    }

    public function testIsPspMerchantKpKeyDoesExistAndHasValueUnavailableImpliesReturningFalse(): void
    {
        $this->container->setFeatures([['feature_key' => 'platform-plugin-payments:payments', 'availability' => 'UNAVAILABLE']]);
        static::assertTrue($this->container->isPspMerchant());
    }

    protected function setUp(): void
    {
        $mockFactory = new MockFactory($this);
        $objectFactory = new TestObjectFactory($mockFactory);

        $this->container = $objectFactory->create(Container::class);
        $this->dependencyMocks = $objectFactory->getDependencyMocks();
    }
}