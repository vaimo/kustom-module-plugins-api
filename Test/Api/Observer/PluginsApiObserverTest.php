<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Test\Api\Observer;

use Klarna\Base\Test\Integration\Helper\ApiRequestTestCase;
use Klarna\PluginsApi\Observer\PluginsApiObserver;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event;
use Magento\Framework\App\ResourceConnection;
use Magento\Store\Model\StoreManagerInterface;

/**
 * @internal
 */
class PluginsApiObserverTest extends ApiRequestTestCase
{
    /**
     * @var PluginsApiObserver
     */
    private $klarnaObserver;
    /**
     * @var Observer
     */
    private $observer;
    /**
     * @var ResourceConnection
     */
    private $connection;
    /**
     * @var StoreManagerInterface
     */
    private $storeManager;

    /**
     *
     * @magentoDbIsolation enabled
     * @magentoAppIsolation enabled
     */
    public function testExecuteNoMarketEnabledImpliesNoRequestSentAndNothingInDatabase(): void
    {
        $this->klarnaObserver->execute($this->observer);

        $connection = $this->connection->getConnection();
        $query = "SELECT * FROM klarna_installation";
        $oldResult = $connection->fetchAll($query);
        static::assertEquals(0, count($oldResult));
    }

    /**
     * @magentoConfigFixture current_store klarna/api/region eu
     * @magentoConfigFixture current_store klarna/api_eu/api_mode 1
     *
     * @magentoDbIsolation enabled
     * @magentoAppIsolation enabled
     */
    public function testExecuteOneMarketEnabledImpliesSuccessfulRequestSentAndResultAddedToDatabase(): void
    {
        $store = $this->storeManager->getStore();
        $this->configureKlarnaCredentials($store, 'eu');

        $this->klarnaObserver->execute($this->observer);

        $connection = $this->connection->getConnection();
        $query = "SELECT * FROM klarna_installation";
        $oldResult = $connection->fetchAll($query);
        static::assertEquals(1, count($oldResult));

        $connection = $this->connection->getConnection();
        $query = "SELECT * FROM klarna_logs";
        $oldResult = $connection->fetchAll($query);
        static::assertEquals(1, count($oldResult));
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->klarnaObserver = $this->objectManager->get(PluginsApiObserver::class);
        $this->observer = $this->objectManager->get(Observer::class);

        $event = $this->objectManager->get(Event::class);
        $event->setData('configData', ['section' => 'payment']);
        $this->observer->setData('event', $event);

        $this->connection = $this->objectManager->get(ResourceConnection::class);
        $this->storeManager = $this->objectManager->get(StoreManagerInterface::class);
    }
}