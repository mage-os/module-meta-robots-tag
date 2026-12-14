<?php

namespace MageOS\MetaRobotsTag\Api;

interface AttributesProviderInterface
{
    public const ATTRIBUTES = [
        'no_index' => 'Do Not Index Page',
        'no_follow' => 'Do Not Follow Links',
        'no_archive' => 'Do Not Archive Page'
    ];

    public const ATTRIBUTES_VALUE = [
        'no_index' => [
            true => 'INDEX',
            false => 'NOINDEX'
        ],
        'no_follow' => [
            true => 'FOLLOW',
            false => 'NOFOLLOW'
        ],
        'no_archive' => [
            true => 'ARCHIVE',
            false => 'NOARCHIVE'
        ]
    ];

    /**
     * Get the admin labels keyed by attribute code.
     *
     * @return array<string, string>
     */
    public function getAttributes(): array;

    /**
     * Get the matching robots directive or the complete directive map.
     *
     * @param bool|string $attributeCode
     * @param bool $flag
     * @return string|string[][]
     */
    public function getAttributeValue($attributeCode = false, bool $flag = false);
}
