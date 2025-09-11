<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Update;

use Magento\Store\Api\Data\StoreInterface;

/**
 * @internal
 */
class Validator
{
    /**
     * @var ContentGenerator
     */
    private ContentGenerator $contentGenerator;

    /**
     * @param ContentGenerator $contentGenerator
     * @codeCoverageIgnore
     */
    public function __construct(ContentGenerator $contentGenerator)
    {
        $this->contentGenerator = $contentGenerator;
    }

    /**
     * Returns true if the merchant on the respective scope and storeId (PSP merchant) - else false (direct merchant)
     *
     * @param string $scope
     * @param int $storeId
     * @return bool
     */
    public function isPspMerchant(string $scope, int $storeId): bool
    {
        $items = $this->contentGenerator->get($scope, $storeId);
        if (count($items) === 0 && $scope !== 'default') {
            $items = $this->contentGenerator->get('default', 0);
        }

        return $this->performCheck($items);
    }

    /**
     * Returns true if the merchant on the respective scope and storeId (PSP merchant) - else false (direct merchant)
     *
     * @param StoreInterface $store
     * @return bool
     */
    public function isPspMerchantByStore(StoreInterface $store): bool
    {
        return $this->isPspMerchant('websites', (int)$store->getWebsiteId());
    }

    /**
     * Performing the check for a configuration level
     *
     * @param array $items
     * @return bool
     */
    private function performCheck(array $items): bool
    {
        if (empty($items)) {
            return false;
        }

        /** @var Container $item */
        foreach ($items as $item) {
            if ($item->isPspMerchant()) {
                continue;
            }

            return false;
        }

        return true;
    }
}
