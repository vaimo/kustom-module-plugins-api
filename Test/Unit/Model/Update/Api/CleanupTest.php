<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Test\Unit\Model\Update\Api;

use Klarna\Base\Test\Unit\Mock\MockFactory;
use Klarna\Base\Test\Unit\Mock\TestObjectFactory;
use Klarna\PluginsApi\Model\Database\Installation;
use Klarna\PluginsApi\Model\Update\Api\Cleanup;
use PHPUnit\Framework\TestCase;
use Magento\Store\Model\Store;

/**
 * @coversDefaultClass \Klarna\PluginsApi\Model\Update\Api\Cleanup
 */
class CleanupTest extends TestCase
{
    /**
     * @var Cleanup
     */
    private Cleanup $cleanup;
    /**
     * @var array
     */
    private array $dependencyMocks;
    /**
     * @var Installation
     */
    private Installation $installation;

    public function testRemoveEntriesOfDisabledMarketsNoInstallationConfigExistsImpliesNothingChanged(): void
    {
        $this->dependencyMocks['api']
            ->method('getAllEnabledMarkets')
            ->willReturn(['eu' => ['eu']], ['na' => ['us', 'mx']]);
        $this->dependencyMocks['installationRepository']->method('getEntriesByScopeAndStore')
            ->willReturn([]);
        $this->cleanup->removeEntriesOfDisabledMarkets();

        $this->installation->expects($this->never())
            ->method('delete');
    }

    public function testRemoveEntriesOfDisabledMarketsInstallationConfigExistsButNoMarketEnabledImpliesEntryDeleted(): void
    {
        $this->dependencyMocks['api']
            ->method('getAllEnabledMarkets')
            ->willReturn([]);
        $this->dependencyMocks['installationRepository']->method('getEntriesByScopeAndStore')
            ->willReturn([$this->installation]);

        $this->dependencyMocks['installationRepository']->expects($this->once())
            ->method('delete');
        $this->cleanup->removeEntriesOfDisabledMarkets();
    }

    public function testRemoveEntriesOfDisabledMarketsInstallationConfigExistsButOtherMarketsEnabledImpliesEntryDeleted(): void
    {
        $this->dependencyMocks['api']
            ->method('getAllEnabledMarkets')
            ->willReturn(['eu' => ['eu']], ['na' => ['us', 'mx']]);

        $this->installation->method('getMarket')
            ->willReturn('abc');
        $this->dependencyMocks['installationRepository']->method('getEntriesByScopeAndStore')
            ->willReturn([$this->installation]);

        $this->dependencyMocks['installationRepository']->expects($this->once())
            ->method('delete');
        $this->cleanup->removeEntriesOfDisabledMarkets();
    }

    public function testRemoveEntriesOfDisabledMarketsInstallationConfigExistsAndMarketEnabledImpliesNothingChanged(): void
    {
        $this->dependencyMocks['api']
            ->method('getAllEnabledMarkets')
            ->willReturn(['eu' => ['eu']], ['na' => ['us', 'mx']]);

        $this->installation->method('getMarket')
            ->willReturn('eu');
        $this->dependencyMocks['installationRepository']->method('getEntriesByScopeAndStore')
            ->willReturn([$this->installation]);

        $this->installation->expects($this->never())
            ->method('delete');
        $this->cleanup->removeEntriesOfDisabledMarkets();
    }
    
    protected function setUp(): void
    {
        $mockFactory = new MockFactory($this);
        $objectFactory = new TestObjectFactory($mockFactory);

        $this->cleanup = $objectFactory->create(Cleanup::class);
        $this->dependencyMocks = $objectFactory->getDependencyMocks();
        
        $this->installation = $this->createMock(Installation::class);

        $store = $this->createMock(Store::class);
        $store->method('load')
            ->willReturn($store);

        $this->dependencyMocks['adminLevel']
            ->method('getStoreId')
            ->willReturn(1);
        $this->dependencyMocks['adminLevel']
            ->method('getScope')
            ->willReturn('websites');
        $this->dependencyMocks['storeFactory']
            ->method('create')
            ->willReturn($store);

    }
}
