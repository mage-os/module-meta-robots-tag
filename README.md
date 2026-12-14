# NoIndex NoFollow NoArchive Tag
NoIndex NoFollow NoArchive Tag extension

### Installation
- Composer:
```
composer require mage-os/module-meta-robots-tag
```

After installation, enable the module
```
bin/magento module:enable MageOS_MetaRobotsTag
```
upgrade your database:
```
bin/magento setup:upgrade
```
and compile the Magento dependency injection:
```
bin/magento setup:di:compile
```

### Usage
Open **Search Engine Optimization** on a product, category or CMS page.
Setting a toggle to **Yes** applies the corresponding robots directive.
Leaving it at **No** keeps the store's configured behavior.

| Setting | Directive |
| --- | --- |
| Do Not Index Page | `NOINDEX` |
| Do Not Follow Links | `NOFOLLOW` |
| Do Not Archive Page | `NOARCHIVE` |

In **Catalog → Products**, open **Columns** and select the settings you want to see.
Each selected column adds a Yes/No filter under **Filters**. All three are hidden by default.

Earlier versions use the shorter labels shown below.

![img.png](img.png)

![img_1.png](img_1.png)

![img_2.png](img_2.png)

You can change the default robots directive under **Content → Design → Configuration → Search Engine Robots**.

![img_3.png](img_3.png)
