var config = {
    config: {
        mixins: {
            'Magento_Ui/js/lib/validation/validator': {
                'Dss_CustomCheckout/js/validation-mixin': true
            },
            'Magento_Checkout/js/action/place-order': {
                'Dss_CustomCheckout/js/order/place-order-mixin': true
            }
        }
    }
};