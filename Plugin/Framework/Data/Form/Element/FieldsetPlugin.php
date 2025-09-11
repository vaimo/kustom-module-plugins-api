<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Plugin\Framework\Data\Form\Element;

use Klarna\AdminSettings\Model\AdminLevel;
use Klarna\PluginsApi\Model\Update\Ux\Section;
use Klarna\PluginsApi\Model\Update\Validator;
use Magento\Framework\Data\Form\Element\Collection;
use Magento\Framework\Data\Form\Element\Fieldset;

/**
 * @internal
 */
class FieldsetPlugin
{

    /**
     * @var Validator
     */
    private Validator $validator;
    /**
     * @var AdminLevel
     */
    private AdminLevel $adminLevel;
    /**
     * @var Section
     */
    private Section $section;

    /**
     * @param Validator $validator
     * @param AdminLevel $adminLevel
     * @param Section $section
     * @codeCoverageIgnore
     */
    public function __construct(Validator $validator, AdminLevel $adminLevel, Section $section)
    {
        $this->validator = $validator;
        $this->adminLevel = $adminLevel;
        $this->section = $section;
    }

    /**
     * Update the Klarna section by removing sections that are not needed for PSP merchants
     *
     * @param Fieldset $subject
     * @param Collection $result
     * @return Collection
     */
    public function afterGetElements(Fieldset $subject, Collection $result)
    {
        if (!$this->validator->isPspMerchant($this->adminLevel->getScope(), $this->adminLevel->getStoreId())) {
            return $result;
        }

        if ($this->section->isKlarnaSection($subject)) {
            return $this->section->removeSubSections($result);
        }

        return $result;
    }
}
