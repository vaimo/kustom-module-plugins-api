<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Test\Unit\Model\Update\Api;

use Klarna\Base\Test\Unit\Mock\MockFactory;
use Klarna\Base\Test\Unit\Mock\TestObjectFactory;
use Klarna\KlarnaApi\Model\Endpoints\PluginsApi\V2\Result;
use Klarna\PluginsApi\Model\Update\Api\Service;
use PHPUnit\Framework\TestCase;
use Random\RandomException;

/**
 * @coversDefaultClass \Model\Update\Service
 */
class ServiceTest extends TestCase
{
    /**
     * @var Service
     */
    private Service $service;
    /**
     * @var Result
     */
    private Result $result;
    /**
     * @var array
     */
    private array $dependencyMocks;

    public function testPostPluginFeaturesEmptyArrayImpliesNothingIsSavedToTheDatabase()
    {
        $this->dependencyMocks['installationRepository']->expects($this->never())
            ->method('saveKlarnaInstallation');
        $this->service->postPluginFeatures();
    }

    public function testPostPluginFeaturesNotEmptyArrayImpliesSaveOperationIsCalled()
    {
        $this->dependencyMocks['pluginsApiService']->method('sendPluginsApiPostRequest')
            ->willReturn([$this->result]);
        $this->dependencyMocks['installationRepository']->expects($this->once())
            ->method('saveKlarnaInstallation');

        $this->service->postPluginFeatures();
    }

    protected function setUp(): void
    {
        $mockFactory = new MockFactory($this);
        $objectFactory = new TestObjectFactory($mockFactory);

        $this->service = $objectFactory->create(Service::class);
        $this->dependencyMocks = $objectFactory->getDependencyMocks();

        $this->result = $mockFactory->create(Result::class);
    }
}
