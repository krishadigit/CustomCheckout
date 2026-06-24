define([
    'jquery',
    'mage/translate'
], function ($, $t) {
    'use strict';

    return function (validator) {
        validator.addRule(
            'validate-gstin',
            function (value) {
                // Jo field empty hoy to validation pass thava do (required alag thi control thay)
                if (value === null || value === undefined || value.length === 0) {
                    return true;
                }

                // Indian GSTIN Regex
                var gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/;
                
                return gstRegex.test(value.toUpperCase());
            },
            $t('Please enter a valid GST Number.')
        );

        return validator;
    };
});