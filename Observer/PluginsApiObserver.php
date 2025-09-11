<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Observer;

use Exception;
use Klarna\KlarnaApi\Model\Exception as KlarnaApiException;
use Klarna\Logger\Model\Logger;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Klarna\PluginsApi\Model\Update\Api\Service;

/**
 * @internal
 */
class PluginsApiObserver implements ObserverInterface
{
    /**
     * @var Service
     */
    private Service $service;
    /**
     * @var Logger
     */
    private Logger $logger;

    /**
     * Constructor
     *
     * @param Service $service
     * @param Logger $logger
     * @codeCoverageIgnore
     */
    public function __construct(Service $service, Logger $logger)
    {
        $this->service = $service;
        $this->logger = $logger;
    }

    /**
     * Checks if the payment section is being saved and makes a request to Plugins API
     *
     * @param Observer $observer
     * @return void
     * @throws KlarnaApiException|Exception|NoSuchEntityException
     */
    public function execute(Observer $observer): void
    {
        try {
            $configData = $observer->getEvent()
                ->getData('configData');
            if (!isset($configData['section']) || $configData['section'] !== 'payment') {
                return;
            }
            $this->service->postPluginFeatures();
        } catch (Exception $e) {
            $this->logger->log('error', 'Request failed fetch Klarna Plugins features: ' . $e->getMessage());
        }
    }
}
