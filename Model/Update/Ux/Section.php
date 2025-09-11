<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Update\Ux;

use Magento\Framework\Data\Form\Element\Fieldset;
use Magento\Framework\Data\Form\Element\Collection;

/**
 * @internal
 */
class Section
{

    private const KLARNA_SUB_SECTION = ['klarna_kco_required', 'klarna_kp_required'];

    /**
     * Returns true if the fieldset is the Klarna section
     *
     * @param Fieldset $fieldset
     * @return bool
     */
    public function isKlarnaSection(Fieldset $fieldset): bool
    {
        return $fieldset->getOriginalData()['id'] === 'klarna_section';
    }

    /**
     * Removing sub sections that are not needed for PSP merchants
     *
     * @param Collection $collection
     * @return Collection
     */
    public function removeSubSections(Collection $collection): Collection
    {
        foreach ($collection as $key => $value) {
            if (in_array($value->getOriginalData()['id'], self::KLARNA_SUB_SECTION)) {
                unset($collection[$key]);
            }
        }

        return $collection;
    }
}
