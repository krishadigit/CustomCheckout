<?php

namespace Dss\CustomCheckout\Model\Plugin\Checkout;

use Magento\Checkout\Block\Checkout\LayoutProcessor as CheckoutLayoutProcessor;

class LayoutProcessor
{
    /**
     * Add custom checkout fields to shipping address fieldset
     *
     * @param CheckoutLayoutProcessor $subject
     * @param array $jsLayout
     * @return array
     */
    public function afterProcess(
        CheckoutLayoutProcessor $subject,
        array $jsLayout
    ): array {

        $customFields = [

            'delivery_instructions' => [
                'label' => __('Delivery Instructions'),
                'placeholder' => __(''),
                'sortOrder' => 250,
                'validation' => [
                    'required-entry' => true,
                    'max_text_length' => 250,
                    'validate-alphanum-with-spaces' => true
                ]
            ],

            'po_number' => [
                'label' => __('PO Number'),
                'placeholder' => __(''),
                'sortOrder' => 251,
                'validation' => [
                    'required-entry' => true,
                    'validate-number' => true
                ]
            ],

            'gst_number' => [
                'label' => __('GST Number'),
                'placeholder' => __(''),
                'sortOrder' => 252,
                'validation' => [
                    'validate-gstin' => true
                ]
            ]
        ];

        foreach ($customFields as $code => $field) {

            $jsLayout['components']['checkout']['children']['steps']
            ['children']['shipping-step']['children']['shippingAddress']
            ['children']['shipping-address-fieldset']['children'][$code] = [

                'component' => 'Magento_Ui/js/form/element/abstract',

                'config' => [
                    'customScope' => 'shippingAddress',
                    'template' => 'ui/form/field',
                    'elementTmpl' => 'ui/form/element/input',
                    'id' => $code
                ],

                'dataScope' => 'shippingAddress.' . $code,

                'label' => $field['label'],

                'provider' => 'checkoutProvider',

                'visible' => true,

                'validation' => $field['validation'],

                'sortOrder' => $field['sortOrder'],

                'placeholder' => $field['placeholder']
            ];
        }

        return $jsLayout;
    }
}
