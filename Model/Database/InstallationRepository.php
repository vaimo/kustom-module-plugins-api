<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Database;

use Exception;
use Klarna\KlarnaApi\Model\Endpoints\PluginsApi\V2\Result;
use Klarna\KlarnaApi\Model\Exception as KlarnaApiException;
use Klarna\PluginsApi\Model\Database\ResourceModel\Installation as InstallationResource;
use Klarna\PluginsApi\Model\Database\ResourceModel\Installation\Collection;
use Klarna\PluginsApi\Model\Database\ResourceModel\Installation\CollectionFactory;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\CouldNotDeleteException;

/**
 * @codeCoverageIgnore
 * @internal
 */
class InstallationRepository
{
    /**
     * @var InstallationFactory
     */
    private $installationFactory;

    /**
     * @var InstallationResource
     */
    private $installationResource;
    /**
     * @var CollectionFactory
     */
    private CollectionFactory $collectionFactory;

    /**
     * @param InstallationFactory $installationFactory
     * @param InstallationResource $installationResource
     * @param CollectionFactory $collectionFactory
     * @codeCoverageIgnore
     */
    public function __construct(
        InstallationFactory $installationFactory,
        InstallationResource $installationResource,
        CollectionFactory $collectionFactory
    ) {
        $this->installationFactory = $installationFactory;
        $this->installationResource = $installationResource;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Getting back entries by scope and store and market
     *
     * @param string $scope
     * @param int $storeId
     * @param string $market
     * @return Installation
     */
    public function getEntriesByScopeAndStoreAndMarket(string $scope, int $storeId, string $market): Installation
    {
        $data = $this->createEmptyCollection()
            ->addFieldToFilter('market', $market)
            ->addFieldToFilter('scope', $scope)
            ->addFieldToFilter('store_id', $storeId)
            ->setOrder('created_at', 'DESC')
            ->getItems();

        if (count($data) > 0) {
            return reset($data);
        }

        return $this->installationFactory->create();
    }

    /**
     * Getting back entries by scope and store
     *
     * @param string $scope
     * @param int $storeId
     * @return array
     */
    public function getEntriesByScopeAndStore(string $scope, int $storeId): array
    {
        return $this->createEmptyCollection()
            ->addFieldToFilter('scope', $scope)
            ->addFieldToFilter('store_id', $storeId)
            ->setOrder('created_at', 'DESC')
            ->getItems();
    }

    /**
     * Get the Klarna installation ID of this specific merchant
     *
     * @return string|null
     */
    public function getKlarnaInstallationId(): string|null
    {
        $items = $this->createEmptyCollection()
            ->getItems();
        if (count($items) === 0) {
            return null;
        }

        return reset($items)->getInstallationId();
    }

    /**
     * Saves an installation record with encrypted installation id
     *
     * @param Result $result
     * @return Installation
     * @throws Exception
     */
    public function saveKlarnaInstallation(Result $result): InstallationInterface
    {
        try {
            $installation = $this->getEntriesByScopeAndStoreAndMarket(
                $result->getScope(),
                $result->getStoreId(),
                $result->getMarket()
            );
            $installation->setInstallationId($result->getKlarnaInstallationId());

            $installation->setInstallationFeatures($result->getApiFeatures());
            $installation->setInstallationAvailableMarkets($result->getApiAvailableMarkets());
            $installation->setStoreId($result->getStoreId());
            $installation->setScope($result->getScope());
            $installation->setMarket($result->getMarket());
            $installation->setRequestData($result->getRequestPayLoad());
            $installation->setUpdatedAt(date('Y-m-d H:i:s'));
            $this->save($installation);
            return $installation;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Save installation record
     *
     * @param InstallationInterface $installation
     * @return void
     * @throws CouldNotSaveException
     */
    public function save(InstallationInterface $installation): void
    {
        try {
            $this->installationResource->save($installation);
        } catch (Exception $e) {
            throw new CouldNotSaveException(__($e->getMessage()));
        }
    }

    /**
     * Returns an empty collection
     *
     * @return Collection
     */
    private function createEmptyCollection(): Collection
    {
        return $this->collectionFactory->create();
    }

    /**
     * Deleting the model
     *
     * @param InstallationInterface $installation
     * @return InstallationInterface
     */
    public function delete(InstallationInterface $installation): InstallationInterface
    {
        try {
            $this->installationResource->delete($installation);
            return $installation;
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(__($e->getMessage()));
        }
    }
}
