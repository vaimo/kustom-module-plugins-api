<?php
/**
 * Copyright © Klarna Bank AB (publ)
 *
 * For the full copyright and license information, please view the NOTICE
 * and LICENSE files that were distributed with this source code.
 */
declare(strict_types=1);

namespace Klarna\PluginsApi\Test\Integration\Model;

use Exception;
use Klarna\Base\Test\Integration\Helper\GenericTestCase;
use Klarna\KlarnaApi\Model\Endpoints\PluginsApi\V2\Responses\PostFeatures\SuccessResponse;
use Klarna\KlarnaApi\Model\Endpoints\PluginsApi\V2\Result;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\DB\Adapter\AdapterInterface;
use Magento\Framework\DB\Select;
use Magento\Framework\Encryption\EncryptorInterface;
use Klarna\PluginsApi\Model\Database\InstallationRepository;
use Klarna\PluginsApi\Model\Database\ResourceModel\Installation as InstallationResource;
use Magento\Store\Model\Store;

/**
 * @internal
 */
class InstallationRepositoryTest extends GenericTestCase
{
    /**
     * @var InstallationRepository
     */
    private $installationRepository;
    /**
     * @var ResourceConnection
     */
    private $connection;
    /**
     * @var InstallationResource
     */
    private $installationResource;
    /**
     * @return EncryptorInterface
     */
    private $encryption;
    /**
     * @var Result
     */
    private $result;
    /**
     * @var SuccessResponse
     */
    private $response;

    /**
     * @var array
     */
    private $data = [
        'klarna_installation_id' => '',
        'available_markets' => ['DE', 'UK', 'US'],
        'features' => [
            [
                'feature_key' => 'platform-plugin-payments:payments',
                'state' => null,
                'availability' => 'AVAILABLE',
                'markets' => ['DE']
            ],
            [
                'feature_key' => 'platform-plugin-payments:recurring',
                'state' => null,
                'availability' => 'AVAILABLE'
            ],
            [
                'feature_key' => 'platform-plugin-on-site-messaging:product-page',
                'state' => null,
                'availability' => 'AVAILABLE'
            ],
            [
                'feature_key' => 'platform-plugin-on-site-messaging:cart-page',
                'state' => null,
                'availability' => ['US']
            ],
            [
                'feature_key' => 'platform-plugin-on-site-messaging:promotional-banner',
                'state' => null,
                'availability' => ['GB']
            ],
            [
                'feature_key' => 'platform-plugin-klarna-express-checkout:1-step',
                'state' => null,
                'availability' => 'AVAILABLE'
            ],
            [
                'feature_key' => 'platform-plugin-klarna-express-checkout:2-step',
                'state' => null,
                'availability' => 'AVAILABLE'
            ],
            [
                'feature_key' => 'platform-plugin-sign-in-with-klarna:account-creation-page',
                'state' => null,
                'availability' => 'AVAILABLE'
            ],
            [
                'feature_key' => 'platform-plugin-sign-in-with-klarna:authentication-page',
                'state' => null,
                'availability' => 'AVAILABLE'
            ],
            [
                'feature_key' => 'platform-plugin-sign-in-with-klarna:cart-page',
                'state' => null,
                'availability' => 'AVAILABLE'
            ],
            [
                'feature_key' => 'platform-plugin-supplementary-purchase-data',
                'state' => null,
                'availability' => 'AVAILABLE'
            ]
        ]
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->installationResource = $this->objectManager->get(InstallationResource::class);
        $this->connection = $this->objectManager->get(ResourceConnection::class);
        $this->installationRepository = $this->objectManager->get(InstallationRepository::class);

        // Unfortunately, we cannot properly test the encryption/decryption of the installation ID
        // as when we encrypt the ID, it will return a encrypted string that equals to an empty string
        // when we decrypt it. This might be because the encryption is done with a different key than the decryption
        // or that the test has a different encryption than what the real code has when it runs the encryption.
        $this->encryption = $this->objectManager->get(EncryptorInterface::class);

        $this->result = $this->objectManager->get(Result::class);
        $store = $this->objectManager->get(Store::class);
        $store->setScope('default');
        $this->result->setStore($store);

        $this->response = $this->objectManager->get(SuccessResponse::class);
    }

    /**
     * @magentoDbIsolation enabled
     * @magentoAppIsolation enabled
     */
    public function testGetKlarnaInstallationIdNoRecordFound(): void
    {
        static::assertEquals(null, $this->installationRepository->getKlarnaInstallationId());
    }

    /**
     * @magentoDbIsolation enabled
     * @magentoAppIsolation enabled
     */
    public function testGetKlarnaInstallationId(): void
    {

        $connection = $this->connection->getConnection();
        $connection->insert('klarna_installation', array_merge($this->data, ['id' => 1]));
        static::assertEquals('', $this->installationRepository->getKlarnaInstallationId());
    }

    /**
     * @magentoDbIsolation enabled
     * @magentoAppIsolation enabled
     */
    public function testSaveKlarnaInstallation(): void
    {
        $this->response->setBody([
            'plugin_installation_id' => $this->data['klarna_installation_id'],
            'available_markets' => ['DE', 'UK', 'US'],
            'features' => $this->data['features']
        ]);
        $this->result->setResponse($this->response);

        $this->installationRepository->saveKlarnaInstallation($this->result);
        $connection = $this->connection->getConnection();
        $query = $connection->select()
            ->from('klarna_installation');
        $this->fetchInstallationAndAssert($connection, $query);
    }

    /**
     * @magentoDbIsolation enabled
     * @magentoAppIsolation enabled
     */
    public function testUpdateKlarnaInstallation(): void
    {
        $connection = $this->connection->getConnection();
        $connection->insert('klarna_installation', array_merge($this->data, ['id' => 1]));

        $this->response->setBody([
            'plugin_installation_id' => $this->data['klarna_installation_id'],
            'available_markets' => ['DE', 'UK', 'US'],
            'features' => $this->data['features']
        ]);
        $this->result->setResponse($this->response);

        $installation = $this->installationRepository->saveKlarnaInstallation($this->result);

        $query = $connection->select()
            ->from('klarna_installation')
            ->where('id = ?', $installation->getId());
        $results = $this->fetchInstallationAndAssert($connection, $query);
        static::assertEquals($installation->getId(), $results[0]['id']);
    }

    /**
     * @param AdapterInterface $connection
     * @param Select $query
     * @return array
     */
    private function fetchInstallationAndAssert(AdapterInterface $connection, Select $query): array
    {
        $results = $connection->fetchAll($query);
        static::assertEquals(
            $this->encryption->decrypt($this->data['klarna_installation_id']),
            $this->encryption->decrypt($results[0]['klarna_installation_id'])
        );
        static::assertEquals($this->data['available_markets'], json_decode($results[0]['available_markets']));
        static::assertEquals($this->data['features'], json_decode($results[0]['features'], true));
        static::assertFalse(empty($results[0]['created_at']));
        static::assertFalse(empty($results[0]['updated_at']));
        return $results;
    }
}
