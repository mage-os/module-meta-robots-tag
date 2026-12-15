<?php

namespace MageOS\MetaRobotsTag\Observer;

use Magento\Cms\Model\Page;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Page\Config as PageConfig;
use MageOS\MetaRobotsTag\Api\SetMetaRobotsInterface;
use Magento\Framework\Exception\LocalizedException;

class SetMetaRobotsPage implements ObserverInterface
{
    /**
     * @var Page|null
     */
    private ?Page $pendingPage = null;

    /**
     * @param PageConfig $pageConfig
     * @param SetMetaRobotsInterface $setMetaRobots
     */
    public function __construct(
        protected readonly PageConfig $pageConfig,
        protected readonly SetMetaRobotsInterface $setMetaRobots
    ) {
    }

    /**
     * Remember the CMS page until Magento has applied its layout XML.
     *
     * @param Observer $observer
     * @return void
     * @throws LocalizedException
     */
    public function execute(Observer $observer)
    {
        // Even reading PageConfig during cms_page_render would build the layout too early.
        $event = $observer->getEvent();
        if ($event->getName() === 'cms_page_render') {
            $this->pendingPage = $event->getData('page');
            return;
        }

        $page = $this->pendingPage;
        if ($page === null) {
            return;
        }

        // A separate layout can be built while the CMS page is still being prepared.
        $handles = $event->getData('layout')->getUpdate()->getHandles();
        if (!in_array('cms_page_view', $handles, true)) {
            return;
        }
        $this->pendingPage = null;

        $actualRobots = array_map('trim', explode(',', (string)$this->pageConfig->getRobots()));
        $robots = $this->setMetaRobots->execute($actualRobots, $page);

        if ($robots != $actualRobots) {
            $this->pageConfig->setRobots(implode(',', $robots));
        }
    }
}
