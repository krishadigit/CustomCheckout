<?php

namespace Dss\CustomCheckout\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;

class SaveToOrder implements ObserverInterface
{
    /**
     * Copy custom checkout fields from quote to order
     *
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        $quote = $observer->getQuote();

        $order = $observer->getOrder();

        $order->setData(
            'delivery_instructions',
            $quote->getData('delivery_instructions')
        );

        $order->setData(
            'po_number',
            $quote->getData('po_number')
        );

        $order->setData(
            'gst_number',
            $quote->getData('gst_number')
        );
    }
}
