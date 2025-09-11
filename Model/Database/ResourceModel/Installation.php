<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Database\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

/**
 * @internal
 */
class Installation extends AbstractDb
{

    /**
     * Constructor
     *
     * @codeCoverageIgnore
     */
    protected function _construct(): void
    {
        $this->_init('klarna_installation', 'id');
    }
}
