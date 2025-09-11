<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Test\Unit\Observer;

use Klarna\Base\Test\Unit\Mock\MockFactory;
use Klarna\Base\Test\Unit\Mock\TestObjectFactory;
use Klarna\PluginsApi\Observer\PluginsApiObserver;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event;
use PHPUnit\Framework\TestCase;

class PluginsApiObserverTest extends TestCase
{
    /**
     * @var PluginsApiObserver
     */
    private $pluginsApiObserver;

    /**
     * @var Observer
     */
    private $observer;

    /**
     * @var Event
     */
    private $event;

    /**
     * @var array
     */
    private array $dependencyMocks;

    public function testExecutePluginsApiObserverShouldMakeRequest()
    {
        $this->dependencyMocks['service']->expects($this->once())
            ->method('postPluginFeatures');
        $this->setupAndExecuteObserver('payment');

    }

    public function testExecutePluginsApiObserverShouldNotMakeRequest()
    {
        $this->dependencyMocks['service']->expects($this->never())
            ->method('postPluginFeatures');
        $this->setupAndExecuteObserver('other');
    }

    private function setupAndExecuteObserver(string $section): void
    {
        $this->observer->expects($this->once())
            ->method('getEvent')
            ->willReturn($this->event);
        $this->event->expects($this->once())
            ->method('getData')
            ->with('configData')
            ->willReturn(['section' => $section]);

        $this->pluginsApiObserver->execute($this->observer);
    }

    protected function setUp(): void
    {
        $mockFactory = new MockFactory($this);
        $objectFactory = new TestObjectFactory($mockFactory);

        $this->pluginsApiObserver = $objectFactory->create(PluginsApiObserver::class);
        $this->dependencyMocks = $objectFactory->getDependencyMocks();

        $this->observer = $mockFactory->create(Observer::class);
        $this->event = $mockFactory->create(Event::class);
    }
}