<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Update\Api;

use Exception;
use Klarna\KlarnaApi\Model\Endpoints\PluginsApi\V2\InstallationId;
use Klarna\KlarnaApi\Model\Endpoints\PluginsApi\V2\Result;
use Klarna\KlarnaApi\Model\Endpoints\PluginsApi\V2\Service as PluginsApiService;
use Klarna\KlarnaApi\Model\Rest\Client;
use Klarna\KlarnaApi\Model\ServiceAbstract;
use Klarna\Logger\Model\Api\Container;
use Klarna\Logger\Model\Logger;
use Klarna\PluginsApi\Model\Database\InstallationRepository;
use Model\Endpoints\PluginsApi\V2\AdminLevel;

/**
 * @internal
 */
class Service extends ServiceAbstract
{

    /**
     * @var Logger
     */
    private Logger $logger;

    /**
     * @var PluginsApiService
     */
    private PluginsApiService $pluginsApiService;
    /**
     * @var InstallationRepository
     */
    private InstallationRepository $installationRepository;
    /**
     * @var Cleanup
     */
    private Cleanup $cleanup;

    /**
     * @param Client $client
     * @param Container $logContainer
     * @param Logger $logger
     * @param PluginsApiService $pluginsApiService
     * @param InstallationRepository $installationRepository
     * @param Cleanup $cleanup
     * @codeCoverageIgnore
     */
    public function __construct(
        Client $client,
        Container $logContainer,
        Logger $logger,
        PluginsApiService $pluginsApiService,
        InstallationRepository $installationRepository,
        Cleanup $cleanup
    ) {
        parent::__construct($client, $logContainer);
        $this->logger = $logger;
        $this->pluginsApiService = $pluginsApiService;
        $this->installationRepository = $installationRepository;
        $this->cleanup = $cleanup;
    }

    /**
     * Firing against the Klarna Plugins API and saving the results to the database
     *
     * @return void
     * @throws Exception
     */
    public function postPluginFeatures(): void
    {
        try {
            $this->cleanup->removeEntriesOfDisabledMarkets();
            $result = $this->pluginsApiService->sendPluginsApiPostRequest();

            /** @var Result $item */
            foreach ($result as $item) {
                $this->installationRepository->saveKlarnaInstallation($item);
            }
        } catch (Exception $e) {
            $this->logger->log('error', $e);
        }
    }
}
