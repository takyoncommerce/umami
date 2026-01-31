<?php
declare(strict_types=1);

namespace Takyon\Umami\Model\OptionSource;

use Magento\Framework\Data\OptionSourceInterface;

class ConnectionType implements OptionSourceInterface
{
    public const CLOUD = 'cloud';
    public const SELF_HOSTED = 'self_hosted';

    public function toOptionArray(): array
    {
        return [
            ['value' => self::CLOUD, 'label' => __('Cloud')],
            ['value' => self::SELF_HOSTED, 'label' => __('Self-hosted')]
        ];
    }
}
