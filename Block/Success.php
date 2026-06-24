<?php

namespace Dss\CustomCheckout\Block;

use Magento\Checkout\Model\Session;
use Magento\Framework\View\Element\Template;

class Success extends Template
{
    /**
     * Stores the checkout session instance.
     *
     * @var Session
     */
    protected $checkoutSession;

    /**
     * Initialize block dependencies.
     *
     * @param Template\Context $context
     * @param Session $checkoutSession
     * @param array $data
     */
    public function __construct(
        Template\Context $context,
        Session $checkoutSession,
        array $data = []
    ) {
        parent::__construct($context, $data);

        $this->checkoutSession = $checkoutSession;
    }

    /**
     * Retrieve the last successfully placed order.
     *
     * @return \Magento\Sales\Model\Order|null
     */
    public function getOrder()
    {
        return $this->checkoutSession->getLastRealOrder();
    }
}
