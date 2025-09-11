<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Database;

use Magento\Framework\Model\AbstractModel;
use Klarna\PluginsApi\Model\Database\ResourceModel\Installation as InstallationResource;
use Magento\Framework\App\ObjectManager;
use Magento\Framework\Encryption\EncryptorInterface;

/**
 * @codeCoverageIgnore
 * @internal
 */
class Installation extends AbstractModel implements InstallationInterface
{
    public const CACHE_TAG = 'klarna_installation';

    /**
     * @var EncryptorInterface
     */
    private EncryptorInterface $encryptor;

    /**
     * @inheritdoc
     */
    public function getIdentities()
    {
        return [self::CACHE_TAG . '_' . $this->getId()];
    }

    /**
     * @inheritdoc
     */
    public function getInstallationId(): string|null
    {
        return $this->encryptor->decrypt($this->_getData('klarna_installation_id'));
    }

    /**
     * @inheritdoc
     */
    public function setInstallationId(string $klarnaInstallationId)
    {
        $this->setData('klarna_installation_id', $this->encryptor->encrypt($klarnaInstallationId));
        return $this;
    }

    /**
     * @inheritdoc
     */
    public function getInstallationFeatures(): array
    {
        return json_decode($this->_getData('features'), true) ?? [];
    }

    /**
     * @inheritdoc
     */
    public function setInstallationFeatures(array $features)
    {
        $this->setData('features', json_encode($features));
        return $this;
    }

    /**
     * @inheritdoc
     */
    public function getInstallationAvailableMarkets(): array
    {
        return json_decode($this->_getData('available_markets'), true) ?? [];
    }

    /**
     * @inheritdoc
     */
    public function setInstallationAvailableMarkets(array $availableMarkets)
    {
        $this->setData('available_markets', json_encode($availableMarkets));
        return $this;
    }

    /**
     * @inheritdoc
     */
    public function getStoreId(): int
    {
        return $this->_getData('store_id');
    }

    /**
     * @inheritdoc
     */
    public function setStoreId(int $storeId): void
    {
        $this->setData('store_id', $storeId);
    }

    /**
     * @inheritdoc
     */
    public function getScope(): string
    {
        return $this->_getData('scope');
    }

    /**
     * @inheritdoc
     */
    public function setScope(string $scope): void
    {
        $this->setData('scope', $scope);
    }

    /**
     * @inheritdoc
     */
    public function getUpdatedAt(): string
    {
        return $this->_getData('updated_at');
    }

    /**
     * @inheritdoc
     */
    public function setUpdatedAt(string $date): void
    {
        $this->setData('updated_at', $date);
    }

    /**
     * @inheritdoc
     */
    public function getCreatedAt(): string
    {
        return $this->_getData('created_at');
    }

    /**
     * @inheritdoc
     */
    public function getMarket(): string
    {
        return $this->_getData('market');
    }

    /**
     * @inheritdoc
     */
    public function setMarket(string $market): void
    {
        $this->setData('market', $market);
    }

    /**
     * @inheritdoc
     */
    public function getRequestData(): array
    {
        return json_decode($this->_getData('request_data'), true) ?? [];
    }

    /**
     * @inheritdoc
     */
    public function setRequestData(array $requestData): void
    {
        $this->setData('request_data', json_encode($requestData));
    }

    /**
     * Constructor
     *
     * @codeCoverageIgnore
     * @codingStandardsIgnoreLine
     */
    protected function _construct(): void
    {
        $this->encryptor = ObjectManager::getInstance()->get(EncryptorInterface::class);

        $this->_init(InstallationResource::class);
    }
}
