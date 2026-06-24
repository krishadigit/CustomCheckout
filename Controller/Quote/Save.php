<?php

namespace Dss\CustomCheckout\Controller\Quote;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Quote\Model\QuoteIdMaskFactory;
use Magento\Quote\Api\CartRepositoryInterface;
use Magento\Framework\Exception\NoSuchEntityException;

class Save extends Action
{
    /**
     * @var QuoteIdMaskFactory
     */
    protected $quoteIdMaskFactory;

    /**
     * @var CartRepositoryInterface
     */
    protected $quoteRepository;

    /**
     * @param Context $context
     * @param QuoteIdMaskFactory $quoteIdMaskFactory
     * @param CartRepositoryInterface $quoteRepository
     */
    public function __construct(
        Context $context,
        QuoteIdMaskFactory $quoteIdMaskFactory,
        CartRepositoryInterface $quoteRepository
    ) {
        parent::__construct($context);

        $this->quoteRepository = $quoteRepository;
        $this->quoteIdMaskFactory = $quoteIdMaskFactory;
    }

    /**
     * Save custom checkout fields to quote
     *
     * @return void
     * @throws NoSuchEntityException
     */
    public function execute()
    {
        $post = $this->getRequest()->getPostValue();

        if ($post) {
            $cartId = $post['cartId'];

            $isCustomer = $post['is_customer'];

            if ($isCustomer === 'false') {
                $cartId = $this->quoteIdMaskFactory
                    ->create()
                    ->load($cartId, 'masked_id')
                    ->getQuoteId();
            }

            $quote = $this->quoteRepository->getActive($cartId);

            if (!$quote->getItemsCount()) {
                throw new NoSuchEntityException(
                    __('Cart doesn\'t contain products')
                );
            }

            $quote->setData(
                'delivery_instructions',
                $post['delivery_instructions']
            );

            $quote->setData(
                'po_number',
                $post['po_number']
            );

            $quote->setData(
                'gst_number',
                $post['gst_number']
            );

            $this->quoteRepository->save($quote);
        }
    }
}
