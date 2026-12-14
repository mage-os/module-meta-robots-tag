<?php

declare(strict_types=1);

namespace MageOS\MetaRobotsTag\Test\Integration;

use Magento\Cms\Model\Page;
use Magento\Cms\Model\ResourceModel\Page as PageResource;
use Magento\Framework\App\Response\Http;
use Magento\TestFramework\Fixture\Config;
use Magento\TestFramework\Fixture\DbIsolation;
use Magento\TestFramework\TestCase\AbstractController;
use PHPUnit\Framework\Attributes\DataProvider;

class CmsPageTest extends AbstractController
{
    /**
     * The page's layout update and its robots override must both reach the response.
     *
     * @param string $layoutField
     * @param int $noIndex
     * @param string $expectedRobots
     * @return void
     */
    #[DbIsolation(true)]
    #[Config('design/search_engine_robots/default_robots', 'INDEX,FOLLOW')]
    #[DataProvider('layoutUpdates')]
    public function testPageLayoutAndRobots(string $layoutField, int $noIndex, string $expectedRobots): void
    {
        $page = $this->_objectManager->create(Page::class);
        $page->addData([
            'title' => 'Store pickup',
            'content' => 'Pick up your order in store.',
            'identifier' => 'robots-store-pickup',
            'stores' => [0],
            'is_active' => 1,
            'page_layout' => '1column',
            'no_index' => $noIndex,
            $layoutField => <<<'XML'
                <referenceContainer name="content">
                    <block class="Magento\Framework\View\Element\Text" name="pickup.hours">
                        <arguments>
                            <argument name="text" xsi:type="string">Collection hours</argument>
                        </arguments>
                    </block>
                </referenceContainer>
                XML,
        ]);
        // The repository rejects new XML updates, but upgraded stores still have them.
        $this->_objectManager->get(PageResource::class)->save($page);

        $this->dispatch('/cms/page/view/page_id/' . $page->getId());
        /** @var Http $response */
        $response = $this->getResponse();
        self::assertSame(200, $response->getStatusCode());
        $html = $response->getBody();
        self::assertStringContainsString('name="robots" content="' . $expectedRobots . '"', $html);
        self::assertStringContainsString('Collection hours', $html);
    }

    /**
     * @return array
     */
    public static function layoutUpdates(): array
    {
        return [
            'page override' => ['layout_update_xml', 1, 'NOINDEX,FOLLOW'],
            'store default' => ['custom_layout_update_xml', 0, 'INDEX,FOLLOW'],
        ];
    }
}
