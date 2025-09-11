<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Test\Unit\Plugin\Framework\Data\Form\Element;

use Klarna\Base\Test\Unit\Mock\MockFactory;
use Klarna\Base\Test\Unit\Mock\TestObjectFactory;
use Klarna\PluginsApi\Plugin\Framework\Data\Form\Element\FieldsetPlugin;
use PHPUnit\Framework\TestCase;
use Magento\Framework\Data\Form\Element\Collection;
use Magento\Framework\Data\Form\Element\Fieldset;

/**
 * @coversDefaultClass \Klarna\PluginsApi\Plugin\Framework\Data\Form\Element\FieldsetPlugin
 */
class FieldsetPluginTest extends TestCase
{
    /**
     * @var FieldsetPlugin
     */
    private FieldsetPlugin $fieldsetPlugin;
    /**
     * @var array
     */
    private array $dependencyMocks;
    /**
     * @var Fieldset
     */
    private Fieldset $fieldset;
    /**
     * @var Collection
     */
    private Collection $collection;

    public function testAfterGetElementsNoPspMerchantImpliesNothingDone(): void
    {
        $this->dependencyMocks['validator']->method('isPspMerchant')
            ->willReturn(false);

        $this->dependencyMocks['section']->expects($this->never())
            ->method('isKlarnaSection');
        $this->dependencyMocks['section']->expects($this->never())
            ->method('removeSubSections');

        $this->fieldsetPlugin->afterGetElements($this->fieldset, $this->collection);
    }

    public function testAfterGetElementsIsPspMerchantButNoKlarnaSectionImpliesNothingDone(): void
    {
        $this->dependencyMocks['validator']->method('isPspMerchant')
            ->willReturn(true);

        $this->dependencyMocks['section']->method('isKlarnaSection')
            ->willReturn(false);
        $this->dependencyMocks['section']->expects($this->never())
            ->method('removeSubSections');

        $this->fieldsetPlugin->afterGetElements($this->fieldset, $this->collection);
    }

    public function testAfterGetElementsIsPspMerchantAndKlarnaSectionImpliesKlarnaSubsectionIsUpdated(): void
    {
        $this->dependencyMocks['validator']->method('isPspMerchant')
            ->willReturn(true);

        $this->dependencyMocks['section']->method('isKlarnaSection')
            ->willReturn(true);
        $this->dependencyMocks['section']->expects($this->once())
            ->method('removeSubSections');

        $this->fieldsetPlugin->afterGetElements($this->fieldset, $this->collection);
    }

    protected function setUp(): void
    {
        $mockFactory = new MockFactory($this);
        $objectFactory = new TestObjectFactory($mockFactory);

        $this->fieldsetPlugin = $objectFactory->create(FieldsetPlugin::class);
        $this->dependencyMocks = $objectFactory->getDependencyMocks();

        $this->fieldset = $mockFactory->create(Fieldset::class);
        $this->collection = $mockFactory->create(Collection::class);
    }
}