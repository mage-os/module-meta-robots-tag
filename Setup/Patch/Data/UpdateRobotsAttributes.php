<?php

declare(strict_types=1);

namespace MageOS\MetaRobotsTag\Setup\Patch\Data;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Entity\Attribute\Source\Boolean;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use MageOS\MetaRobotsTag\Api\AttributesProviderInterface;

/**
 * Update the original admin labels and make the robots flags available in the product grid.
 */
class UpdateRobotsAttributes implements DataPatchInterface
{
    private const ORIGINAL_LABELS = [
        'no_index' => 'No index',
        'no_follow' => 'No follow',
        'no_archive' => 'No archive',
    ];

    /**
     * @param EavSetupFactory $eavSetupFactory
     * @param ModuleDataSetupInterface $setup
     */
    public function __construct(
        private readonly EavSetupFactory $eavSetupFactory,
        private readonly ModuleDataSetupInterface $setup
    ) {
    }

    /**
     * @inheritdoc
     */
    public function apply(): self
    {
        $eavSetup = $this->eavSetupFactory->create(['setup' => $this->setup]);
        foreach ([Product::ENTITY, Category::ENTITY] as $entityType) {
            foreach (self::ORIGINAL_LABELS as $code => $originalLabel) {
                $attribute = $eavSetup->getAttribute($entityType, $code);
                if (!$attribute || $attribute['is_user_defined']) {
                    continue;
                }

                $changes = [];
                if ($attribute['frontend_label'] === $originalLabel) {
                    $changes['frontend_label'] = AttributesProviderInterface::ATTRIBUTES[$code];
                }
                if ($entityType === Product::ENTITY) {
                    $changes['is_used_in_grid'] = 1;
                    $changes['is_filterable_in_grid'] = 1;
                    // The grid needs a source model to populate its Yes/No filter.
                    if (!$attribute['source_model']) {
                        $changes['source_model'] = Boolean::class;
                    }
                }
                if ($changes) {
                    $eavSetup->updateAttribute($entityType, $code, $changes);
                }
            }
        }

        return $this;
    }

    /**
     * @inheritdoc
     */
    public static function getDependencies(): array
    {
        return [ProductAttributes::class, CategoryAttributes::class];
    }

    /**
     * @inheritdoc
     */
    public function getAliases(): array
    {
        return [];
    }
}
