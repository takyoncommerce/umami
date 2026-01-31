<?php
declare(strict_types=1);

namespace Takyon\Umami\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;
use Takyon\Umami\Model\OptionSource\ConnectionType;

class Config
{
    private const XML_PATH_ENABLED = 'umami/general/enabled';
    private const XML_PATH_CONNECTION_TYPE = 'umami/general/connection_type';
    private const XML_PATH_BASE_URL = 'umami/general/base_url';
    private const XML_PATH_WEBSITE_ID = 'umami/general/website_id';

    private const CLOUD_BASE_URL = 'https://cloud.umami.is';

    public function __construct(private ScopeConfigInterface $scopeConfig)
    {
    }

    public function isEnabled(?int $storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORES,
            $storeId
        );
    }

    public function getBaseUrl(?int $storeId = null): ?string
    {
        $connectionType = $this->scopeConfig->getValue(
            self::XML_PATH_CONNECTION_TYPE,
            ScopeInterface::SCOPE_STORES,
            $storeId
        );

        if ($connectionType === ConnectionType::CLOUD) {
            return self::CLOUD_BASE_URL;
        }

        $baseUrl = $this->scopeConfig->getValue(
            self::XML_PATH_BASE_URL,
            ScopeInterface::SCOPE_STORES,
            $storeId
        );

        return $baseUrl ? rtrim($baseUrl, '/') : null;
    }

    public function getUmamiWebsiteId(?int $storeId = null): ?string
    {
        return $this->scopeConfig->getValue(
            self::XML_PATH_WEBSITE_ID,
            ScopeInterface::SCOPE_STORES,
            $storeId
        );
    }
}
