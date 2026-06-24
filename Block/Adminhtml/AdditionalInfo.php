<?php

namespace Dss\CustomCheckout\Block\Adminhtml;

use Magento\Backend\Block\Template;
use Magento\Framework\Registry;

class AdditionalInfo extends Template
{
    /**
     * @var Registry
     */
    protected $registry;

    /**
     * @param Template\Context $context
     * @param Registry $registry
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        Registry $registry,
        array $data = []
    ) {
        $this->registry = $registry;
        parent::__construct($context, $data);
    }

    /**
     * Get Order
     *
     * @return \Magento\Sales\Model\Order|null
     */
    public function getOrder()
    {
        $order = $this->registry->registry('current_order');

        if ($order && $order->getId()) {
            return $order;
        }

        $invoice = $this->registry->registry('current_invoice');

        if ($invoice && $invoice->getId()) {
            return $invoice->getOrder();
        }

        $shipment = $this->registry->registry('current_shipment');

        if ($shipment && $shipment->getId()) {
            return $shipment->getOrder();
        }

        return null;
    }
}
