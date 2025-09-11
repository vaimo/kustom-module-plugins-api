<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Test\Unit\Model\Update;

use Klarna\Base\Test\Unit\Mock\MockFactory;
use Klarna\Base\Test\Unit\Mock\TestObjectFactory;
use Klarna\PluginsApi\Model\Database\Installation;
use Klarna\PluginsApi\Model\Update\Container;
use Klarna\PluginsApi\Model\Update\ContentGenerator;
use PHPUnit\Framework\TestCase;

/**
 * @coversDefaultClass \Klarna\PluginsApi\Model\Update\ContentGenerator
 */
class ContentGeneratorTest extends TestCase
{
    /**
     * @var ContentGenerator
     */
    private ContentGenerator $contentGenerator;
    /**
     * @var array
     */
    private array $dependencyMocks;
    /**
     * @var Installation
     */
    private Installation $installation;
    /**
     * @var Container
     */
    private Container $container;

    public function testGetNothingFoundInDatabaseImpliesReturningEmptyArray(): void
    {
        $this->dependencyMocks['installationRepository']->expects($this->once())
            ->method('getEntriesByScopeAndStore')
            ->willReturn([]);

        static::assertEquals([], $this->contentGenerator->get('scope', 1));
    }

    public function testGetItemFoundInDatabaseImpliesReturningFilledArray(): void
    {
        $this->dependencyMocks['installationRepository']->expects($this->once())
            ->method('getEntriesByScopeAndStore')
            ->willReturn([$this->installation]);

        $this->dependencyMocks['containerFactory']->method('create')
            ->willReturn($this->container);

        static::assertEquals([$this->container], $this->contentGenerator->get('scope', 1));
    }

    protected function setUp(): void
    {
        $mockFactory = new MockFactory($this);
        $objectFactory = new TestObjectFactory($mockFactory);

        $this->contentGenerator = $objectFactory->create(ContentGenerator::class);
        $this->dependencyMocks = $objectFactory->getDependencyMocks();

        $this->installation = $mockFactory->create(Installation::class);
        $this->installation->method('getInstallationFeatures')
            ->willReturn([]);
        $this->container = $mockFactory->create(Container::class);
    }
}
