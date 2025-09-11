<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Model\Update;

use Klarna\PluginsApi\Model\Database\Installation;
use Klarna\PluginsApi\Model\Database\InstallationRepository;

/**
 * @internal
 */
class ContentGenerator
{
    /**
     * @var InstallationRepository
     */
    private InstallationRepository $installationRepository;
    /**
     * @var ContainerFactory
     */
    private ContainerFactory $containerFactory;

    /**
     * @param InstallationRepository $installationRepository
     * @param ContainerFactory $containerFactory
     * @codeCoverageIgnore
     */
    public function __construct(InstallationRepository $installationRepository, ContainerFactory $containerFactory)
    {
        $this->installationRepository = $installationRepository;
        $this->containerFactory = $containerFactory;
    }

    /**
     * Getting back the content for the given scope and store
     *
     * @param string $scope
     * @param int $storeId
     * @return array
     */
    public function get(string $scope, int $storeId): array
    {
        $result = [];

        $entries = $this->installationRepository->getEntriesByScopeAndStore($scope, $storeId);

        /** @var Installation $entry */
        foreach ($entries as $entry) {
            /** @var Container $container */
            $container = $this->containerFactory->create();
            $container->setFeatures($entry->getInstallationFeatures());

            $result[] = $container;
        }

        return $result;
    }
}
