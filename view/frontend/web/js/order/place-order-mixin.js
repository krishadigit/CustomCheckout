define([
    'jquery',
    'mage/utils/wrapper',
    'Magento_CheckoutAgreements/js/model/agreements-assigner',
    'Magento_Checkout/js/model/quote',
    'Magento_Customer/js/model/customer',
    'mage/url',
    'Magento_Checkout/js/model/error-processor'
], function (
    $,
    wrapper,
    agreementsAssigner,
    quote,
    customer,
    urlBuilder,
    errorProcessor
) {
    'use strict';

    return function (placeOrderAction) {

        return wrapper.wrap(
            placeOrderAction,
            function (originalAction, paymentData, messageContainer) {

                agreementsAssigner(paymentData);

                var isCustomer = customer.isLoggedIn();

                var quoteId = quote.getQuoteId();

                var url = urlBuilder.build('customcheckout/quote/save');

                var deliveryInstructions = $('[name="delivery_instructions"]').val();

                var poNumber = $('[name="po_number"]').val();

                var gstNumber = $('[name="gst_number"]').val();

                var payload = {
                    cartId: quoteId,
                    delivery_instructions: deliveryInstructions,
                    po_number: poNumber,
                    gst_number: gstNumber,
                    is_customer: isCustomer
                };

                $.ajax({
                    url: url,
                    data: payload,
                    dataType: 'text',
                    type: 'POST'
                }).done(function () {

                    console.log('Custom fields saved');

                }).fail(function (response) {

                    errorProcessor.process(response);
                });

                return originalAction(paymentData, messageContainer);
            }
        );
    };
});