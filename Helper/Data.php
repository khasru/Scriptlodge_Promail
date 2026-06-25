<?php
/**
 * Copyright © Scriptlodge. All rights reserved.
 * See LICENSE.txt for license details.
 */

declare(strict_types=1);

namespace Scriptlodge\Promail\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Framework\HTTP\Client\CurlFactory;
use Magento\Store\Model\ScopeInterface;
use Psr\Log\LoggerInterface;

class Data extends AbstractHelper
{
    public const CONFIG_PATH_ENABLED = 'promail/general/enabled';
    public const CONFIG_PATH_API_KEY = 'promail/general/api_key';
    public const CONFIG_PATH_PRIVATE_KEY = 'promail/general/privat_key';
    public const CONFIG_PATH_EMAIL = 'promail/general/email';
    public const CONFIG_PATH_CRON_STORE_IDS = 'promail/sync/cron_store_ids';

    /**
     * @var EncryptorInterface
     */
    protected $_encryptor;

    /**
     * @var CurlFactory
     */
    protected $_curlFactory;

    /**
     * @var LoggerInterface
     */
    protected $_logger;

    /**
     * @param Context            $context
     * @param EncryptorInterface $encryptor
     * @param CurlFactory        $curlFactory
     * @param LoggerInterface    $logger
     */
    public function __construct(
        Context $context,
        EncryptorInterface $encryptor,
        CurlFactory $curlFactory,
        LoggerInterface $logger
    ) {
        $this->_encryptor = $encryptor;
        $this->_curlFactory = $curlFactory;
        $this->_logger = $logger;
        parent::__construct($context);
    }

    /**
     * Read a config value for the Promail section.
     *
     * @param string      $path
     * @param string|null $scopeType
     * @param string|null $scopeCode
     * @param bool        $decrypt
     * @return mixed
     */
    public function getConfigValue(
        string $path,
        ?string $scopeType = ScopeInterface::SCOPE_STORE,
        ?string $scopeCode = null,
        bool $decrypt = false
    ) {
        $value = $this->scopeConfig->getValue($path, $scopeType, $scopeCode);
        if ($decrypt && $value !== null && $value !== '') {
            return $this->_encryptor->decrypt((string)$value);
        }

        return $value;
    }

    /**
     * Promail API and sync settings from store configuration.
     *
     * @return array{enabled: mixed, key: string, privatkey: string, your_email: string, store_ids: mixed}
     */
    public function getConfiguration(): array
    {
        return [
            'enabled' => $this->getConfigValue(self::CONFIG_PATH_ENABLED),
            'key' => (string)$this->getConfigValue(self::CONFIG_PATH_API_KEY, null, null, true),
            'privatkey' => (string)$this->getConfigValue(self::CONFIG_PATH_PRIVATE_KEY, null, null, true),
            'your_email' => (string)$this->getConfigValue(self::CONFIG_PATH_EMAIL),
            'store_ids' => $this->getConfigValue(self::CONFIG_PATH_CRON_STORE_IDS),
        ];
    }

    /**
     * Whether the integration is enabled.
     */
    public function isEnabled(): bool
    {
        return (int)$this->getConfigValue(self::CONFIG_PATH_ENABLED) === 1;
    }

    /**
     * Store view IDs configured for cron sync. Empty array means all stores.
     *
     * @return int[]
     */
    public function getCronStoreIds(): array
    {
        $value = $this->getConfigValue(self::CONFIG_PATH_CRON_STORE_IDS);
        if ($value === null || $value === '') {
            return [];
        }

        $ids = is_array($value) ? $value : explode(',', (string)$value);

        return array_values(array_filter(array_map('intval', $ids)));
    }

    /**
     * Check whether a store view is included in sync scope.
     *
     * @param int $storeId
     */
    public function isStoreAllowed(int $storeId): bool
    {
        $allowed = $this->getCronStoreIds();

        return $allowed === [] || in_array($storeId, $allowed, true);
    }

    /**
     * Send HTTP request to Promail API.
     *
     * @param string $url
     * @param string $body
     * @param string $method
     * @return string|false
     */
    public function sendCurlRequest(string $url, string $body = '', string $method = 'POST')
    {
        if (!$this->isEnabled()) {
            return false;
        }

        $curl = $this->_curlFactory->create();
        $curl->setTimeout(45);
        $curl->addHeader('Content-Type', 'application/json');

        if ($method === 'POST') {
            $curl->post($url, $body);
        } else {
            $curl->get($url);
        }

        $status = $curl->getStatus();
        $result = $curl->getBody();

        if ($status === 200 || $status === 202) {
            return $result;
        }

        $this->_logger->error(
            'Promail API request failed',
            [
                'url' => $url,
                'status' => $status,
                'body' => $body,
            ]
        );

        return false;
    }
}
