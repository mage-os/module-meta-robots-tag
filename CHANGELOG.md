## [1.3.0] - 2026-12-15
### Added
- The "Do Not Index Page", "Do Not Follow Links" and "Do Not Archive Page" product attributes can be added as columns to the admin product grid (Catalog → Products → Columns), each with a Yes/No filter; the columns are hidden by default (#6).
- Add the `Setup\Patch\Data\UpdateRobotsAttributes` data patch to make the product attributes available in the grid and update the original labels on existing installations, preserving custom labels and saved values (requires `bin/magento setup:upgrade`).
### Changed
- Rename the `no_index`, `no_follow` and `no_archive` admin labels from "No index", "No follow" and "No archive" to "Do Not Index Page", "Do Not Follow Links" and "Do Not Archive Page" on products, categories and CMS pages (#6).
- Move the category robots toggles below the meta description, in the same order as the product and CMS page controls (#6).
### Fixed
- Fixed CMS pages losing the blocks and forms added by their layout update XML (`layout_update_xml` and `custom_layout_update_xml`), even with all robots flags off: the robots directives are now applied after `layout_generate_blocks_after` instead of during `cms_page_render`, which built the layout before Magento added that XML. Clear the layout and full-page caches after upgrading (#8).

## [1.2.2] - 2026-12-03
### Fixed
- Do not show the `no_index`, `no_follow` and `no_archive` product and category attributes on the storefront (e.g. "No index: No" in the product "More Information" tab): they are now created with `visible_on_front => false`.
- Add the `Setup\Patch\Data\HideAttributesOnFront` data patch to set `is_visible_on_front` to `0` on existing installations (requires `bin/magento setup:upgrade`).

## [1.2.1] - 2026-04-21
### Changed
- PHP 8.5 compatibility (also keeps PHP 8.2, 8.3 and 8.4 compatibility).
- Declare explicit PHP version constraint in `composer.json` (`~8.2.0||~8.3.0||~8.4.0||~8.5.0`).
- Cast `PageConfig::getRobots()` result to string before `explode()` to avoid deprecation/fatal when the metadata value is `null`.
- Add missing return types and cleanup PHPDoc blocks on `Model\SetMetaRobots`, `Observer\SetMetaRobotsCatalog`, `Setup\Patch\Data\*`.
- Promote constructor-promoted properties from `private readonly` to `protected readonly` to ease extension.

## [1.2.0] - 2025-10-07
### Changed
- Rename the composer package from `mage-os/meta-robots-tag` to `mage-os/module-meta-robots-tag`.

## [1.1.0] - 2025-10-01
### Changed
- Refactor `Model\SetMetaRobots`: extract `updateRobotsValue()`, rename `myInArray()` to `findCaseInsensitiveMatch()` and add parameter types.
- Use `private readonly` constructor property promotion in `Model\SetMetaRobots`, `Observer\*` and `Setup\Patch\Data\*`.
- Declare explicit `public` visibility on the `Api\AttributesProviderInterface` constants.
### Removed
- Remove the `Zend_Validate_Exception` references from `Setup\Patch\Data\*`.

## [1.0.0] - 07/01/2025
### Added
- First module version
