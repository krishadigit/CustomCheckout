<?php

namespace Dss\CustomCheckout\Model\Order\Pdf;

class Shipment extends \Magento\Sales\Model\Order\Pdf\Shipment
{
    /**
     * Insert order information into PDF
     *
     * @param \Zend_Pdf_Page $page
     * @param mixed $obj
     * @param bool $putOrderId
     * @return void
     */
    protected function insertOrder(&$page, $obj, $putOrderId = true)
    {
        parent::insertOrder($page, $obj, $putOrderId);

        if ($obj instanceof \Magento\Sales\Model\Order) {
            $order = $obj;
        } elseif ($obj instanceof \Magento\Sales\Model\Order\Shipment) {
            $order = $obj->getOrder();
        } else {
            return;
        }

        $this->drawAdditionalInfo($page, $order);
    }

    /**
     * Draw additional information block in PDF
     *
     * @param \Zend_Pdf_Page $page
     * @param \Magento\Sales\Model\Order $order
     * @return void
     */
    private function drawAdditionalInfo(&$page, $order)
    {
        $page->setFillColor(new \Zend_Pdf_Color_Rgb(0.93, 0.92, 0.92));
        $page->setLineColor(new \Zend_Pdf_Color_GrayScale(0.5));
        $page->setLineWidth(0.5);

        $blockTop = $this->y;

        $page->drawRectangle(25, $blockTop, 570, $blockTop - 25);

        $this->_setFontBold($page, 12);
        $page->setFillColor(new \Zend_Pdf_Color_GrayScale(0));
        $page->drawText(__('Additional Information'), 35, $blockTop - 15, 'UTF-8');

        $this->y = $blockTop - 40;
        $this->_setFontRegular($page, 10);

        $hasData = false;

        if ($order->getData('delivery_instructions')) {
            $page->drawText(
                __('Delivery Instructions: ') . $order->getData('delivery_instructions'),
                35,
                $this->y,
                'UTF-8'
            );
            $this->y -= 15;
            $hasData = true;
        }

        if ($order->getData('po_number')) {
            $page->drawText(
                __('PO Number: ') . $order->getData('po_number'),
                35,
                $this->y,
                'UTF-8'
            );
            $this->y -= 15;
            $hasData = true;
        }

        if ($order->getData('gst_number')) {
            $page->drawText(
                __('GST Number: ') . $order->getData('gst_number'),
                35,
                $this->y,
                'UTF-8'
            );
            $this->y -= 15;
            $hasData = true;
        }

        if (!$hasData) {
            $page->drawText(__('N/A'), 35, $this->y, 'UTF-8');
            $this->y -= 15;
        }

        $blockBottom = $this->y - 10;

        $page->drawLine(25, $blockTop - 25, 25, $blockBottom);
        $page->drawLine(570, $blockTop - 25, 570, $blockBottom);
        $page->drawLine(25, $blockBottom, 570, $blockBottom);

        $this->y = $blockBottom - 15;
    }
}
