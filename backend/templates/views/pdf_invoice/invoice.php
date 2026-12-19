<?php defined( 'ABSPATH' ) || exit; // Block direct access. ?>

<table width="100%" border="0" cellspacing="0" cellpadding="30"><tr><td>

            <table width="100%" border="0" cellspacing="6" cellpadding="4">
                <tr class="wceazy_pi_emulator_invoice_title"><td style="color: #6E32C9; font-size: 25px; font-weight: bold;">INVOICE</td></tr>
                <tr>
                    <td width="50%" valign="top">
                        <img class="wceazy_pi_emulator_shop_logo" width="90px" src="<?php echo WCEAZY_IMG_DIR."modules/pdf_invoice/no-image.jpg"; ?>" />
                    </td>
                    <td width="50%" valign="top" align="right">
                        <p class="wceazy_pi_emulator_invoice_number" style="font-size: 12px;">INVOICE <b>#1001</b></p>
                        <p class="wceazy_pi_emulator_invoice_date" style="font-size: 10px;">Invoice Date: <b>####/##/##</b></p>
                        <p class="wceazy_pi_emulator_order_number" style="font-size: 10px;">Order No.: <b>########</b></p>
                        <p class="wceazy_pi_emulator_order_date" style="font-size: 10px;">Order Date: <b>####/##/##</b></p>
                        <p class="wceazy_pi_emulator_ssn_id" style="font-size: 10px;">SSN: <b>########</b></p>
                        <p class="wceazy_pi_emulator_vat_id" style="font-size: 10px;">VAT: <b>########</b></p>
                    </td>
                </tr>
            </table>

            <table width="100%" border="0" cellspacing="0" cellpadding="0" style="border-bottom: 1px solid #cccccc;"><tr><td></td></tr></table>
            <table width="100%" border="0" cellspacing="0" cellpadding="5"><tr><td></td></tr></table>


            <table width="100%" border="0" cellspacing="0" cellpadding="4">
                <tr>
                    <td class="wceazy_pi_emulator_from_address" width="33.33%" valign="top">
                        <table width="100%" border="0" cellspacing="0" cellpadding="10" style="background-color: #F6F5FA;"><tr><td style="font-size: 10px;"><b>From Address</b></td></tr></table>

                        <table width="100%" border="0" cellspacing="0" cellpadding="5"><tr><td>
                                    <p style="font-size: 10px;">Name of the shop</p>
                                    <p style="font-size: 10px;">Shop Address</p>
                                    <p style="font-size: 10px;">City</p>
                                    <p style="font-size: 10px;">Country</p>
                                    <p style="font-size: 10px;">Zip Code</p>
                                </td></tr></table>

                    </td>
                    <td class="wceazy_pi_emulator_billing_address" width="33.33%" valign="top">
                        <table width="100%" border="0" cellspacing="0" cellpadding="10" style="background-color: #F6F5FA;"><tr><td style="font-size: 10px;"><b>Billing Address</b></td></tr></table>

                        <table width="100%" border="0" cellspacing="0" cellpadding="5"><tr><td>
                                    <p style="font-size: 10px;">Billing to Name</p>
                                    <p style="font-size: 10px;">Billing Address</p>
                                    <p style="font-size: 10px;">City</p>
                                    <p style="font-size: 10px;">Country</p>
                                    <p style="font-size: 10px;">Zip Code</p>

                                    <p class="wceazy_pi_emulator_email" style="font-size: 10px;">
                                        Biller Email Address
                                    </p>
                                    <p class="wceazy_pi_emulator_phone" style="font-size: 10px;">
                                        Biller Phone Number
                                    </p>
                                </td></tr></table>

                    </td>
                    <td class="wceazy_pi_emulator_shipping_address" width="33.33%" valign="top">
                        <table width="100%" border="0" cellspacing="0" cellpadding="10" style="background-color: #F6F5FA;"><tr><td style="font-size: 10px;"><b>Shipping Address</b></td></tr></table>

                        <table width="100%" border="0" cellspacing="0" cellpadding="5"><tr><td>
                                    <p style="font-size: 10px;">Shipping to Name</p>
                                    <p style="font-size: 10px;">Shipping Address</p>
                                    <p style="font-size: 10px;">City</p>
                                    <p style="font-size: 10px;">Country</p>
                                    <p style="font-size: 10px;">Zip Code</p>
                                </td></tr></table>
                    </td>
                </tr>
            </table>


            <table width="100%" border="0" cellspacing="0" cellpadding="5"><tr><td></td></tr></table>


            <table width="100%" border="0" cellspacing="0" cellpadding="10">
                <tr>
                    <td style="background-color: #F6F5FA; border-bottom: 1px solid #cccccc; border-top: 1px solid #cccccc; font-size: 10px;"><b>SKU</b></td>
                    <td style="background-color: #F6F5FA; border-bottom: 1px solid #cccccc; border-top: 1px solid #cccccc; font-size: 10px;"><b>PRODUCT</b></td>
                    <td style="background-color: #F6F5FA; border-bottom: 1px solid #cccccc; border-top: 1px solid #cccccc; font-size: 10px;"><b>QUANTITY</b></td>
                    <td style="background-color: #F6F5FA; border-bottom: 1px solid #cccccc; border-top: 1px solid #cccccc; font-size: 10px;"><b>PRICE</b></td>
                    <td style="background-color: #F6F5FA; border-bottom: 1px solid #cccccc; border-top: 1px solid #cccccc; font-size: 10px;"><b>TOTAL PRICE</b></td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #cccccc; font-size: 10px;" valign="middle">001</td>
                    <td style="border-bottom: 1px solid #cccccc; font-size: 10px;" valign="middle">Name of the product</td>
                    <td style="border-bottom: 1px solid #cccccc; font-size: 10px;" valign="middle">1</td>
                    <td style="border-bottom: 1px solid #cccccc; font-size: 10px;" valign="middle">$0.00</td>
                    <td style="border-bottom: 1px solid #cccccc; font-size: 10px;" valign="middle">$0.00</td>
                </tr>
                <tr>
                    <td style="border-bottom: 1px solid #cccccc; font-size: 10px;" valign="middle">001</td>
                    <td style="border-bottom: 1px solid #cccccc; font-size: 10px;" valign="middle">Name of the product</td>
                    <td style="border-bottom: 1px solid #cccccc; font-size: 10px;" valign="middle">1</td>
                    <td style="border-bottom: 1px solid #cccccc; font-size: 10px;" valign="middle">$0.00</td>
                    <td style="border-bottom: 1px solid #cccccc; font-size: 10px;" valign="middle">$0.00</td>
                </tr>

                <tr>
                    <td style="border-bottom: 1px solid #cccccc;" valign="middle">&nbsp;</td>
                    <td style="border-bottom: 1px solid #cccccc;" valign="middle">&nbsp;</td>
                    <td style="border-bottom: 1px solid #cccccc;" valign="middle">&nbsp;</td>
                    <td style="border-bottom: 1px solid #cccccc;" valign="middle" align="right">
                        <p style="font-size: 11px;">Subtotal</p>
                        <p style="font-size: 11px;">Shipping</p>
                        <p style="font-size: 11px;">Discount</p>
                        <p style="font-size: 11px;">Fee</p>
                    </td>
                    <td style="border-bottom: 1px solid #cccccc;" valign="middle">
                        <p style="font-size: 11px;">$0.00</p>
                        <p style="font-size: 11px;">$0.00</p>
                        <p style="font-size: 11px;">$0.00</p>
                        <p style="font-size: 11px;">$0.00</p>
                    </td>
                </tr>

                <tr>
                    <td style="border-bottom: 1px solid #cccccc;" valign="middle">&nbsp;</td>
                    <td style="border-bottom: 1px solid #cccccc;" valign="middle">&nbsp;</td>
                    <td style="border-bottom: 1px solid #cccccc;" valign="middle">&nbsp;</td>
                    <td style="border-bottom: 1px solid #cccccc;" valign="middle" align="right">
                        <p style="font-size: 13px;">Total</p>
                    </td>
                    <td style="border-bottom: 1px solid #cccccc;" valign="middle">
                        <p style="font-size: 13px;">$0.00</p>
                    </td>
                </tr>
            </table>

            <table width="100%" border="0" cellspacing="5" cellpadding="0"><tr><td></td></tr></table>
            <table class="wceazy_pi_emulator_payment_method" width="100%" border="0" cellspacing="0" cellpadding="0"><tr><td>Payment Method: COD</td></tr></table>
            <table class="wceazy_pi_emulator_customer_note" width="100%" border="0" cellspacing="0" cellpadding="0"><tr><td>Customer Note:</td></tr></table>

            <table width="100%" border="0" cellspacing="10" cellpadding="0"><tr><td></td></tr></table>
            <table class="wceazy_pi_emulator_footer" width="100%" border="0" cellspacing="0" cellpadding="0"><tr><td align="center">Custom Footer Text</td></tr></table>


        </td></tr></table>

