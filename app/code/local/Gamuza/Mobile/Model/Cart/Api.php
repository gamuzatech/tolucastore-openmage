<?php
/**
 * @package     Gamuza_Mobile
 * @copyright   Copyright (c) 2017 Gamuza Technologies (http://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

class Gamuza_Mobile_Model_Cart_Api extends Mage_Checkout_Model_Api_Resource
{
    use Gamuza_Mobile_Trait_Api_Resource;

    protected $_quoteAmountAttributes = array(
        'items_count', 'items_qty',
        'grand_total', 'base_grand_total',
        'subtotal', 'base_subtotal',
        'subtotal_with_discount', 'base_subtotal_with_discount',
    );

    protected $_intAttributes = array(
        /* info */
        'items_count', 'customer_gender',
        /* address */
        'region_id',
        /* item */
        'custom_weight',
    );

    protected $_floatAttributes = array(
        /* info */
        'items_qty', 'grand_total', 'base_grand_total', 'subtotal', 'base_subtotal', 'subtotal_with_discount', 'base_subtotal_with_discount',
        /* address */
        'weight', 'shipping_amount', 'base_shipping_amount', 'discount_amount', 'base_discount_amount', 'shipping_discount_amount', 'base_shipping_discount_amount',
        /* item */
        'price', 'base_price', 'custom_price', 'discount_percent', 'row_total', 'base_row_total', 'row_total_with_discount', 'row_weight',
        /* split */
        'total', 'amount', 'cash_amount', 'change_amount',
    );

    protected $_boolAttributes = array(
        'is_app', 'is_bot', 'is_zap', 'is_pdv',
        'is_openpix', 'is_pagcripto', 'is_picpay',
        'is_multi_payment', 'is_default',
    );

    protected $_orderAttributes = array(
        'increment_id', 'protect_code', 'coupon_code',
        'shipping_method', 'shipping_description',
        'base_shipping_discount_amount',
        'base_discount_amount', 'base_shipping_amount', 'base_tax_amount',
        'base_subtotal', 'base_grand_total',
        'total_item_count', 'total_qty_ordered',
        'base_currency_code',
        'customer_firstname', 'customer_lastname', 'customer_taxvat',
        'brazil_rg_ie', 'brazil_ie_icms',
        'weight', 'bot_type', 'waiter_name',
        'is_app', 'is_bot', 'is_zap', 'is_pdv',
        'is_openpix', 'is_pagcripto', 'is_picpay',
        'is_multi_payment',
        'created_at', 'updated_at',
    );

    protected $_orderPaymentAttributes = array(
        'base_shipping_captured', 'shipping_captured', 'amount_refunded',
        'base_amount_paid', 'amount_canceled', 'base_amount_authorized',
        'base_amount_paid_online', 'base_amount_refunded_online', 'base_shipping_amount',
        'shipping_amount', 'amount_paid', 'amount_authorized',
        'base_amount_ordered', 'base_shipping_refunded', 'shipping_refunded',
        'base_amount_refunded', 'amount_ordered', 'base_amount_canceled',
        'additional_data', 'method', 'cc_status_description', 'last_trans_id',
        'cc_owner', 'cc_type', 'additional_information', 'cc_trans_id',
        'cc_approval', 'cc_installments', 'cc_status', 'cc_last4', 'ext_payment_id',
        'blockchain_address', 'blockchain_amount',
        'pagcripto_currency', 'pagcripto_address', 'pagcripto_status', 'pagcripto_payment_request',
        'pagcripto_amount', 'pagcripto_confirmations', 'pagcripto_received_amount',
        'picpay_status', 'picpay_url',
        'openpix_status', 'openpix_url', 'openpix_transaction_id', 'openpix_correlation_id',
        'deferred_installments_qty', 'deferred_interval_days', 'deferred_first_due_days',
        'deferred_fee_percentage', 'deferred_fee_amount',
        'brazil_pix_key',
    );

    protected $_orderPaymentSplitAttributes = array(
        'method', 'total', 'amount',
        'cash_amount', 'change_amount', 'change_type',
        'cc_type', 'po_number',
        'customer_name', 'is_default',
    );

    /**
     * Retrieve amount information about quote
     *
     * @param  $quoteId
     * @param  $store
     * @return array
     */
    public function amount($code = null, $store = null, $dob = null)
    {
        if (empty ($code))
        {
            $this->_fault ('customer_code_not_specified');
        }

        $quote = $this->_getCustomerQuote($code, $store, $dob);

        $result = $this->_getAttributes($quote, 'quote', $this->_quoteAmountAttributes);

        foreach ($this->_intAttributes as $code)
        {
            if (array_key_exists ($code, $result))
            {
                $result [$code] = intval ($result [$code]);
            }
        }

        foreach ($this->_floatAttributes as $code)
        {
            if (array_key_exists ($code, $result))
            {
                $result [$code] = floatval ($result [$code]);
            }
        }

        return $result;
    }

    /**
     * @param  $quoteId
     * @param  $store
     * @return void
     */
    public function totals($code = null, $store = null, $dob = null)
    {
        if (empty ($code))
        {
            $this->_fault ('customer_code_not_specified');
        }

        $quote = $this->_getCustomerQuote($code, $store, $dob);

        $totals = $quote->getTotals();

        $totalsResult = array();

        foreach ($totals as $total)
        {
            $totalsResult[] = array(
                "code" => $total->getCode(),
                "title" => $total->getTitle(),
                "amount" => floatval($total->getValue()),
                "quote_id" => intval($quote->getId()),
            );
        }

        return $totalsResult;
    }

    /**
     * Create an order from the shopping cart (quote)
     *
     * @param  $quoteId
     * @param  $store
     * @param  $agreements array
     * @return string
     */
    public function createOrder($code = null, $agreements = null, $store = null, $dob = null, $note = null)
    {
        $order = $this->_createOrder ($code, $agreements, $store, $dob, $note);

        $result = array(
            'order' => $this->_getAttributes ($order, 'order', $this->_orderAttributes),
            'pagcripto'    => null,
            'picpay'       => null,
            'openpix'      => null,
            'sitef_pinpad' => null,
            'brazil_pix'   => null,
            'pagseguropro' => null,
        );

        $result ['order']['payment'] = $this->_getAttributes ($order->getPayment(), 'order_payment', $this->_orderPaymentAttributes);

        foreach ($order->getSplitPayments () as $payment)
        {
            $split = $this->_getAttributes ($payment, 'order_payment_split', $this->_orderPaymentSplitAttributes);

            foreach ($this->_floatAttributes as $attribute)
            {
                if (array_key_exists ($attribute, $split))
                {
                    $split [$attribute] = floatval ($split [$attribute]);
                }
            }

            foreach ($this->_intAttributes as $attribute)
            {
                if (array_key_exists ($attribute, $split))
                {
                    $split [$attribute] = intval ($split [$attribute]);
                }
            }

            foreach ($this->_boolAttributes as $attribute)
            {
                if (array_key_exists ($attribute, $split))
                {
                    $split [$attribute] = boolval ($split [$attribute]);
                }
            }

            $result ['order']['payment_split'][] = $split;
        }

        $result ['order']['payment_method'] = $order->getPayment ()->getMethod ();

        foreach ($this->_boolAttributes as $code)
        {
            if (array_key_exists ($code, $result ['order']))
            {
                $result ['order'][$code] = boolval ($result ['order'][$code]);
            }
        }

        $payment = $order->getPayment ();

        if (Mage::helper ('core')->isModuleEnabled ('Gamuza_PagCripto')
            && !strcmp ($payment->getMethod (), Gamuza_PagCripto_Model_Payment_Method_Payment::CODE))
        {
            $transaction = Mage::getModel ('pagcripto/transaction')->load ($order->getIncrementId(), 'order_increment_id');

            if ($transaction && $transaction->getId ())
            {
                $result ['pagcripto'] = array (
                    'status'   => $transaction->getStatus (),
                    'currency' => $transaction->getCurrency (),
                    'address'  => $transaction->getAddress (),
                    'amount'   => $transaction->getAmount (),
                );
            }
        }

        if (Mage::helper ('core')->isModuleEnabled ('Gamuza_PicPay')
            && !strcmp ($payment->getMethod (), Gamuza_PicPay_Model_Payment_Method_Payment::CODE))
        {
            $transaction = Mage::getModel ('picpay/transaction')->load ($order->getIncrementId(), 'order_increment_id');

            if ($transaction && $transaction->getId ())
            {
                $result ['picpay'] = array (
                    'status' => $transaction->getStatus (),
                    'url'    => $transaction->getPaymentUrl (),
                    'qrcode_content' => $transaction->getQrcodeContent (),
                    'qrcode_base64'  => $transaction->getQrcodeBase64 (),
                );
            }
        }

        if (Mage::helper ('core')->isModuleEnabled ('Gamuza_OpenPix')
            && !strcmp ($payment->getMethod (), Gamuza_OpenPix_Model_Payment_Method_Payment::CODE))
        {
            $transaction = Mage::getModel ('openpix/transaction')->load ($order->getIncrementId(), 'order_increment_id');

            if ($transaction && $transaction->getId ())
            {
                $result ['openpix'] = array (
                    'status' => $transaction->getStatus (),
                    'url'    => $transaction->getPaymentLinkUrl (),
                    'qrcode_image_url' => $transaction->getQrcodeImageUrl (),
                );
            }
        }

        if (Mage::helper ('core')->isModuleEnabled ('Gamuza_Sitef')
            && !strcmp ($payment->getMethod (), Gamuza_Sitef_Model_Payment_Method_Pinpad::CODE))
        {
            $transaction = Mage::getModel ('sitef/pinpad_transaction')->load ($order->getId(), 'order_id');

            if ($transaction && $transaction->getId ())
            {
                $result ['sitef_pinpad'] = array (
                    'payment_id'           => intval   ($transaction->getPaymentId ()),
                    'payment_confirmation' => intval   ($transaction->getPaymentConfirmation ()),
                    'payment_amount'       => floatval ($transaction->getPaymentAmount ()),
                );
            }
        }

        if (Mage::helper ('core')->isModuleEnabled ('Gamuza_Brazil')
            && !strcmp ($payment->getMethod (), Gamuza_Brazil_Model_Payment_Method_Pix::CODE))
        {
            $result ['brazil_pix'] = array (
                'key'          => Mage::getStoreConfig ('payment/gamuza_brazil_pix/key'),
                'instructions' => Mage::getStoreConfig ('payment/gamuza_brazil_pix/instructions'),
                'brazil_pix_key' => $payment->getData (Gamuza_Brazil_Helper_Data::ORDER_PAYMENT_ATTRIBUTE_BRAZIL_PIX_KEY),
            );
        }

        if (Mage::helper ('core')->isModuleEnabled ('RicardoMartins_PagSeguroPro')
            && !strcmp ($payment->getMethod (), RicardoMartins_PagSeguroPro_Model_Payment_Boleto::CODE))
        {
            $result ['pagseguropro'] = array (
                'transaction_id' => $payment->getAdditionalInformation ('transaction_id'),
                'billet_url'     => $payment->getAdditionalInformation ('boletoUrl'),
            );
        }

        Mage::dispatchEvent ('gamuza_mobile_cart_order_api_create_after', array ('order' => $order, 'result' => & $result));

        return $result;
    }

    /**
     * Create an order from the shopping cart (quote)
     *
     * @param  $quoteId
     * @param  $store
     * @param  $agreements array
     * @return string
     */
    protected function _createOrder($code = null, $agreements = null, $store = null, $dob = null, $note = null)
    {
        if (empty ($code))
        {
            $this->_fault ('customer_code_not_specified');
        }

        $requiredAgreements = Mage::helper('checkout')->getRequiredAgreementIds();

        if (!empty($requiredAgreements))
        {
            if (empty ($agreements) || !is_array($agreements))
            {
                $this->_fault ('required_agreements_are_not_specified');
            }

            $diff = array_diff($agreements, $requiredAgreements);

            if (!empty($diff))
            {
                $this->_fault('required_agreements_are_not_all');
            }
        }

        $quote = $this->_getCustomerQuote($code, $store, $dob, $note);

        if ($quote->getIsMultiShipping())
        {
            $this->_fault('invalid_checkout_type');
        }

        /*
        if ($quote->getCheckoutMethod() == Mage_Checkout_Model_Api_Resource_Customer::MODE_GUEST
                && !Mage::helper('checkout')->isAllowedGuestCheckout($quote, $quote->getStoreId())
        )
        {
            $this->_fault('guest_checkout_is_not_enabled');
        }
        */

        /** @var $customerResource Mage_Checkout_Model_Api_Resource_Customer */
        $customerResource = Mage::getModel("checkout/api_resource_customer");

        $isNewCustomer = $customerResource->prepareCustomerForQuote($quote);

        /*
         * Validate: is_in_stock
         */
        foreach ($quote->getAllItems () as $item)
        {
            $stockItem = Mage::getModel ('catalogInventory/stock_item')->loadByProduct ($item->getProductId ());

            if (!$stockItem || !$stockItem->getId () || !$stockItem->getIsInStock ())
            {
                $this->_fault ('create_order_fault', sprintf ('%s: %s', Mage::helper ('mobile')->__('This product is currently out of stock.'), $item->getProduct ()->getName ()));
            }

            if ($stockItem && $stockItem->getId () && $stockItem->getMinSaleQty () > $item->getQty ())
            {
                $this->_fault ('create_order_fault', sprintf ('%s: %s', Mage::helper ('mobile')->__('The minimum quantity allowed for purchase is %s.', $stockItem->getMinSaleQty ()), $item->getProduct ()->getName ()));
            }
        }

        try
        {
            Mage::getSingleton('api/session')->setData('PsPayment', serialize($quote->getPayment()->getAdditionalInformation())); // pagseguro_cc

            $quote->collectTotals();

            /** @var $service Mage_Sales_Model_Service_Quote */
            $service = Mage::getModel('sales/service_quote', $quote);
            $service->submitAll();

            if ($isNewCustomer)
            {
                try
                {
                    $customerResource->involveNewCustomer($quote);
                }
                catch (Exception $e)
                {
                    Mage::logException($e);
                }
            }

            $order = $service->getOrder();

            if ($order)
            {
                Mage::dispatchEvent('checkout_type_onepage_save_order_after',
                    array('order' => $order, 'quote' => $quote)
                );

                try
                {
                    $order->queueNewOrderEmail();
                }
                catch (Exception $e)
                {
                    Mage::logException($e);
                }
            }

            Mage::dispatchEvent('checkout_submit_all_after',
                array('order' => $order, 'quote' => $quote)
            );

            $quote->setIsActive (0)->save (); // not_discard
        }
        catch (Mage_Core_Exception $e)
        {
            $this->_fault('create_order_fault', $e->getMessage());
        }

        return $order;
    }

    /**
     * @param  $store
     * @return bool
     */
    public function clear ($code = null, $store = null, $dob = null)
    {
        if (empty ($code))
        {
            $this->_fault ('customer_code_not_specified');
        }

        $quote = $this->_getCustomerQuote ($code, $store, $dob);

        $quote->delete (); // discard

        return true;
    }

    public function draft ($code = null, $store = null, $dob = null, $note = null)
    {
        if (empty ($code))
        {
            $this->_fault ('customer_code_not_specified');
        }

        $quote = $this->_getCustomerQuote ($code, $store, $dob, $note);

        Mage::dispatchEvent ('mobile_order_api_draft_before', array ('order' => $quote, 'type' => __FUNCTION__));

        $result = Mage::app ()
            ->getLayout ()
            ->createBlock ('mobile/adminhtml_order_draft')
            ->setArea (Mage_Core_Model_App_Area::AREA_ADMINHTML)
            ->setOrder ($quote)
            ->setTemplate ('gamuza/mobile/order/draft.phtml')
            ->toHtml ();

        return $result;
    }

    public function kitchen ($code = null, $store = null, $dob = null, $note = null)
    {
        if (empty ($code))
        {
            $this->_fault ('customer_code_not_specified');
        }

        $currentPrinterId = Mage::helper ('mobile')->getPrinterId ();

        $quote = $this->_getCustomerQuote ($code, $store, $dob, $note);

        $resource = Mage::getSingleton ('core/resource');
        $read  = $resource->getConnection ('core_read');
        $table = $resource->getTableName ('sales/quote_item');

        $result = null;

        foreach ($quote->getAllVisibleItems () as $item)
        {
            $itemIsPrinted = $read->fetchOne(
                " SELECT is_printed FROM {$table} WHERE item_id = ? ",
                $item->getId ()
            );

            if (boolval ($itemIsPrinted))
            {
                continue; // skip
            }

            $printerId = intval ($item->getPrinterId ());

            if ($printerId != $currentPrinterId)
            {
                continue; // skip
            }

            Mage::dispatchEvent ('mobile_order_api_draft_before', array ('order' => $quote, 'type' => __FUNCTION__, 'item' => $item));

            $html = Mage::app ()
                ->getLayout ()
                ->createBlock ('mobile/adminhtml_order_kitchen')
                ->setArea (Mage_Core_Model_App_Area::AREA_ADMINHTML)
                ->setOrder ($quote)
                ->setItem ($item)
                ->setTemplate ('gamuza/mobile/order/kitchen.phtml')
                ->toHtml ();

            $result .= $html;
        }

        return $result;
    }

    /**
     * Retrieve list of stores
     *
     * @param null|object|array $filters
     * @return array
     */
    public function stores ($filters = null)
    {
        return $this->_getStoreList ($filters);
    }

    public function pdv ($code = null, $store = null, $dob = null, $table_id = 0, $card_id = 0, $customer_id = 0, $note = null, $name = null, $cellphone = null, $waiter = null)
    {
        if (!Mage::helper ('core')->isModuleEnabled ('Toluca_PDV'))
        {
            $this->_fault ('pdv_is_not_enabled');
        }

        if (empty ($code))
        {
            $this->_fault ('customer_code_not_specified');
        }

        $quote = $this->_getCustomerQuote ($code, $store, $dob, $note, false);

        /**
         * getCustomerEmail
         */
        Mage::app ()->getStore ()->setConfig (
            Toluca_PDV_Helper_Data::XML_PATH_DEFAULT_EMAIL_PREFIX, 'pdv'
        );

        $cashierId  = Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DEFAULT_CASHIER);
        $operatorId = Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DEFAULT_OPERATOR);
        $customerId = Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DEFAULT_CUSTOMER);

        if ($customer_id > 0)
        {
            $customerId = $customer_id;
        }

        $collection = Mage::getModel ('sales/quote')->getCollection ()
            ->addFieldToFilter ('is_active',       array ('eq' => '1'))
            ->addFieldToFilter ('pdv_customer_id', array ('eq' => $customerId))
            ->addFieldToFilter ('pdv_table_id',    array ('eq' => $table_id))
            ->addFieldToFilter ('pdv_card_id',     array ('eq' => $card_id))
        ;

        if (!Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_CASHIER_SHOW_OPERATOR_CARTS))
        {
            $collection
                ->addFieldToFilter ('pdv_cashier_id',  array ('eq' => $cashierId))
                ->addFieldToFilter ('pdv_operator_id', array ('eq' => $operatorId))
            ;
        }

        $cartId = $collection->getFirstItem ()->getId ();

        $cartId = Mage::getModel ('pdv/cart_api')->create ($cashierId, $operatorId, $customerId, $cartId, $table_id, $card_id, $note, $name, $cellphone, $waiter);

        $cart = Mage::getModel ('sales/quote')
            ->setStoreId (Mage_Core_Model_App::DISTRO_STORE_ID)
            ->load ($cartId)
            ->setData (Gamuza_Mobile_Helper_Data::ORDER_ATTRIBUTE_IS_COMANDA, '1')
            ->setData (Gamuza_Mobile_Helper_Data::ORDER_ATTRIBUTE_IS_PRINTED, '0')
            ->save ()
        ;

        $result = false;

        try
        {
            $oldToNew = [];

            foreach ($quote->getAllItems () as $item)
            {
                if (Mage::helper ('core')->isModuleEnabled ('Gamuza_Basic')
                    && in_array ($item->getProduct ()->getTypeId (), array(
                        Gamuza_Basic_Model_Catalog_Product_Type_Giveaway::TYPE_GIVEAWAY,
                )))
                {
                    continue;
                }

                $cartItem = clone $item;
                $cartItem->setId (null);
                $cartItem->setQuote ($cart);

                $oldToNew [$item->getId()] = $cartItem;
            }

            foreach ($quote->getAllItems() as $item)
            {
                if (Mage::helper ('core')->isModuleEnabled ('Gamuza_Basic')
                    && in_array ($item->getProduct ()->getTypeId (), array(
                        Gamuza_Basic_Model_Catalog_Product_Type_Giveaway::TYPE_GIVEAWAY,
                )))
                {
                    continue;
                }

                $child = $oldToNew[$item->getId()];

                if ($item->getParentItemId())
                {
                    $parent = $oldToNew[$item->getParentItemId()];

                    $child->setParentItem($parent);
                }

                $cart->addItem ($child);

                Mage::dispatchEvent ('sales_quote_product_add_after', array ('items' => array ($child)));
            }

            $cart->collectTotals ()->save ();

            $result = true;

            $quote->delete (); // discard
        }
        catch (Exception $e)
        {
            $this->_fault ('create_quote_fault', $e->getMessage ());
        }

        return $result;
    }
}

