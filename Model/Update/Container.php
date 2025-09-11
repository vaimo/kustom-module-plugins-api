<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Update;

/**
 * @internal
 */
class Container
{

    /**
     * @var array
     */
    private array $features = [];

    /**
     * Setting the features
     *
     * @param array $features
     * @return $this
     */
    public function setFeatures(array $features): self
    {
        $this->features = $features;
        return $this;
    }

    /**
     * Returns true if its a PSP merchant else false if its a direct merchant
     *
     * @return bool
     */
    public function isPspMerchant(): bool
    {
        if (empty($this->features)) {
            return false;
        }

        foreach ($this->features as $feature) {
            if ($feature['feature_key'] !== 'platform-plugin-payments:payments') {
                continue;
            }

            return $feature['availability'] !== 'AVAILABLE';
        }

        return true;
    }
}
