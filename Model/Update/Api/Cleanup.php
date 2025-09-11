<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Update\Api;

use Klarna\AdminSettings\Model\AdminLevel;
use Klarna\AdminSettings\Model\Configurations\Api;
use Klarna\PluginsApi\Model\Database\Installation;
use Klarna\PluginsApi\Model\Database\InstallationRepository;
use Magento\Store\Model\StoreFactory;

/**
 * @internal
 */
class Cleanup
{
    /**
     * @var AdminLevel
     */
    private AdminLevel $adminLevel;
    /**
     * @var StoreFactory
     */
    private StoreFactory $storeFactory;
    /**
     * @var InstallationRepository
     */
    private InstallationRepository $installationRepository;
    /**
     * @var Api
     */
    private Api $api;

    /**
     * @param AdminLevel $adminLevel
     * @param StoreFactory $storeFactory
     * @param InstallationRepository $installationRepository
     * @param Api $api
     * @codeCoverageIgnore
     */
    public function __construct(
        AdminLevel $adminLevel,
        StoreFactory $storeFactory,
        InstallationRepository $installationRepository,
        Api $api
    ) {
        $this->adminLevel = $adminLevel;
        $this->storeFactory = $storeFactory;
        $this->installationRepository = $installationRepository;
        $this->api = $api;
    }

    /**
     * Removing entries of disabled markets
     *
     * @return void
     */
    public function removeEntriesOfDisabledMarkets(): void
    {
        $storeId = $this->adminLevel->getStoreId();
        $scope = $this->adminLevel->getScope();

        $store = $this->storeFactory->create()->load($storeId);
        $store->setScope($scope);

        $enabledMarkets = $this->api->getAllEnabledMarkets($store);
        $marketList = array_reduce($enabledMarkets, 'array_merge', []);

        $installationSettings = $this->installationRepository->getEntriesByScopeAndStore($scope, $storeId);

        /** @var Installation $installation */
        foreach ($installationSettings as $installation) {
            if (!in_array($installation->getMarket(), $marketList)) {
                $this->installationRepository->delete($installation);
            }
        }
    }
}
