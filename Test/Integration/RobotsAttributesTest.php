<?php

declare(strict_types=1);

namespace MageOS\MetaRobotsTag\Test\Integration;

use Magento\Catalog\Model\Category;
use Magento\Catalog\Model\Product;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Eav\Setup\EavSetup;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\Helper\Bootstrap;
use MageOS\MetaRobotsTag\Setup\Patch\Data\UpdateRobotsAttributes;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RobotsAttributesTest extends TestCase
{
    /**
     * Verify the installed attributes and the options used by the product grid.
     *
     * @param string $code
     * @param string $label
     * @return void
     */
    #[DataProvider('attributes')]
    public function testCatalogAttributeSettings(string $code, string $label): void
    {
        $config = Bootstrap::getObjectManager()->get(Config::class);
        foreach ([Product::ENTITY, Category::ENTITY] as $entityType) {
            $attribute = $config->getAttribute($entityType, $code);
            self::assertSame($label, $attribute->getFrontendLabel());
            self::assertFalse((bool)$attribute->getIsUserDefined());
            self::assertSame(ScopedAttributeInterface::SCOPE_STORE, (int)$attribute->getIsGlobal());
            self::assertFalse((bool)$attribute->getIsVisibleOnFront());
        }

        $productAttribute = $config->getAttribute(Product::ENTITY, $code);
        self::assertTrue((bool)$productAttribute->getIsUsedInGrid());
        self::assertFalse((bool)$productAttribute->getIsVisibleInGrid());
        self::assertTrue((bool)$productAttribute->getIsFilterableInGrid());
        self::assertTrue($productAttribute->usesSource());
        $options = $productAttribute->getSource()->getAllOptions();
        self::assertEqualsCanonicalizing([0, 1], array_column($options, 'value'));
    }

    /**
     * @return array
     */
    public static function attributes(): array
    {
        return [
            ['no_index', 'Do Not Index Page'],
            ['no_follow', 'Do Not Follow Links'],
            ['no_archive', 'Do Not Archive Page'],
        ];
    }

    /**
     * An existing store may have renamed some of the module's attributes.
     *
     * @return void
     */
    #[DbIsolation(true)]
    public function testUpgradePreservesCustomLabels(): void
    {
        $objectManager = Bootstrap::getObjectManager();
        // Keep the fixture's setup cache separate from the upgrade.
        $setup = $objectManager->create(EavSetup::class, [
            'setup' => $objectManager->create(ModuleDataSetupInterface::class),
        ]);
        $setup->updateAttribute(Product::ENTITY, 'no_index', [
            'frontend_label' => 'Hide product from search engines',
            'is_used_in_grid' => 0,
            'is_filterable_in_grid' => 0,
            'source_model' => null,
        ]);
        $setup->updateAttribute(Category::ENTITY, 'no_index', 'frontend_label', 'No index');

        $objectManager->create(UpdateRobotsAttributes::class)->apply();

        $config = $objectManager->get(Config::class);
        $config->clear();
        $product = $config->getAttribute(Product::ENTITY, 'no_index');
        self::assertSame('Hide product from search engines', $product->getFrontendLabel());
        self::assertTrue((bool)$product->getIsFilterableInGrid());
        self::assertTrue($product->usesSource());
        self::assertSame('Do Not Index Page', $config->getAttribute(Category::ENTITY, 'no_index')->getFrontendLabel());
    }
}
