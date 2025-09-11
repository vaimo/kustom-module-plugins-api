<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Database\ResourceModel\Installation;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Klarna\PluginsApi\Model\Database\Installation;
use Klarna\PluginsApi\Model\Database\ResourceModel\Installation as InstallationResourceModel;

/**
 * @internal
 */
class Collection extends AbstractCollection
{
    /**
     * Constructor
     *
     * @codeCoverageIgnore
     */
    protected function _construct(): void
    {
        $this->_init(Installation::class, InstallationResourceModel::class);
    }
}
