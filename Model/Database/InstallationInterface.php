<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Database;

/**
 * @internal
 */
interface InstallationInterface
{
    /**
     * Get Klarna installation ID
     *
     * @return string|null
     */
    public function getInstallationId(): string|null;

    /**
     * Set Klarna installation ID
     *
     * @param string $klarnaInstallationId
     * @return $this
     */
    public function setInstallationId(string $klarnaInstallationId);

    /**
     * Get Klarna installation features
     *
     * @return array
     */
    public function getInstallationFeatures(): array;

    /**
     * Set Klarna installation features
     *
     * @param array $features
     * @return $this
     */
    public function setInstallationFeatures(array $features);

    /**
     * Get Klarna installation available markets
     *
     * @return array
     */
    public function getInstallationAvailableMarkets(): array;

    /**
     * Set Klarna installation available markets
     *
     * @param array $availableMarkets
     * @return $this
     */
    public function setInstallationAvailableMarkets(array $availableMarkets);

    /**
     * Get Klarna installation updated at
     *
     * @param string $date
     * @return string
     */
    public function getUpdatedAt(): string;

    /**
     * Setting the updated at date
     *
     * @param string $date
     * @return void
     */
    public function setUpdatedAt(string $date): void;

    /**
     * Get Klarna installation created at
     *
     * @param string $date
     * @return string
     */
    public function getCreatedAt(): string;

    /**
     * Getting back the store ID
     *
     * @return int
     */
    public function getStoreId(): int;

    /**
     * Setting the store ID
     *
     * @param int $storeId
     * @return void
     */
    public function setStoreId(int $storeId): void;

    /**
     * Getting back the scope
     *
     * @return string
     */
    public function getScope(): string;

    /**
     * Setting the scope
     *
     * @param string $scope
     * @return void
     */
    public function setScope(string $scope): void;

    /**
     * Getting back the market
     *
     * @return string
     */
    public function getMarket(): string;

    /**
     * Setting the market
     *
     * @param string $market
     * @return void
     */
    public function setMarket(string $market): void;

    /**
     * Getting back the request data
     *
     * @return string
     */
    public function getRequestData(): array;

    /**
     * Setting the request data
     *
     * @param array $requestData
     * @return void
     */
    public function setRequestData(array $requestData): void;
}
