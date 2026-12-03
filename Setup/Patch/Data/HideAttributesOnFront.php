<?php

namespace MageOS\MetaRobotsTag\Setup\Patch\Data;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Product;
use Magento\Eav\Setup\EavSetupFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use MageOS\MetaRobotsTag\Api\AttributesProviderInterface;

/**
 * Set "Visible on Catalog Pages on Storefront" to No for the attributes created by previous versions
 */
class HideAttributesOnFront implements DataPatchInterface
{
    /**
     * @param EavSetupFactory $eavSetup
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param AttributesProviderInterface $attributesProvider
     */
    public function __construct(
        protected readonly EavSetupFactory $eavSetup,
        protected readonly ModuleDataSetupInterface $moduleDataSetup,
        protected readonly AttributesProviderInterface $attributesProvider
    ) {
    }

    /**
     * @return void
     * @throws LocalizedException
     */
    public function apply(): void
    {
        $eavSetup = $this->eavSetup->create(['setup' => $this->moduleDataSetup]);

        foreach ([Product::ENTITY, Category::ENTITY] as $entityType) {
            foreach (array_keys($this->attributesProvider->getAttributes()) as $attributeCode) {
                if ($eavSetup->getAttributeId($entityType, $attributeCode)) {
                    $eavSetup->updateAttribute($entityType, $attributeCode, 'is_visible_on_front', 0);
                }
            }
        }
    }

    /**
     * @return array
     */
    public static function getDependencies(): array
    {
        return [
            ProductAttributes::class,
            CategoryAttributes::class
        ];
    }

    /**
     * @return array
     */
    public function getAliases(): array
    {
        return [];
    }
}
