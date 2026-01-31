<?php
declare(strict_types=1);

namespace Takyon\Umami\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Takyon\Umami\Model\Config;

class Init implements ArgumentInterface
{
    public function __construct(private Config $config)
    {
    }

    public function isEnabled(): bool
    {
        return $this->config->isEnabled();
    }

    public function getScriptUrl(): ?string
    {
        $baseUrl = $this->config->getBaseUrl();
        return $baseUrl ? $baseUrl . '/script.js' : null;
    }

    public function getUmamiWebsiteId(): ?string
    {
        return $this->config->getUmamiWebsiteId();
    }
}
