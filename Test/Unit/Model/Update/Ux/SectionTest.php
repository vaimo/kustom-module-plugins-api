<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Test\Unit\Model\Update\Ux;

use Klarna\Base\Test\Unit\Mock\MockFactory;
use Klarna\Base\Test\Unit\Mock\TestObjectFactory;
use Klarna\PluginsApi\Model\Update\Ux\Section;
use PHPUnit\Framework\TestCase;
use Magento\Framework\Data\Form\Element\Collection;
use Magento\Framework\Data\Form\Element\Fieldset;

/**
 * @coversDefaultClass \Klarna\PluginsApi\Model\Update\Ux\Section
 */
class SectionTest extends TestCase
{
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
    /**
     * @var Section
     */
    private Section $section;

    public function testIsKlarnaSectionNoKlarnaSectionImpliesReturningFalse(): void
    {
        $this->fieldset->method('getOriginalData')
            ->willReturn(['id' => 'any_section']);
        static::assertFalse($this->section->isKlarnaSection($this->fieldset));
    }

    public function testIsKlarnaSectionIsKlarnaSectionImpliesReturningTrue(): void
    {
        $this->fieldset->method('getOriginalData')
            ->willReturn(['id' => 'klarna_section']);
        static::assertTrue($this->section->isKlarnaSection($this->fieldset));
    }

    protected function setUp(): void
    {
        $mockFactory = new MockFactory($this);
        $objectFactory = new TestObjectFactory($mockFactory);

        $this->section = $objectFactory->create(Section::class);
        $this->dependencyMocks = $objectFactory->getDependencyMocks();

        $this->fieldset = $mockFactory->create(Fieldset::class, [], ['getOriginalData']);
        $this->collection = $mockFactory->create(Collection::class);
    }
}