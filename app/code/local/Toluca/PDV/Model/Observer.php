<?php
/**
 * @package     Toluca_PDV
 * @copyright   Copyright (c) 2022 Gamuza Technologies (http://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

class Toluca_PDV_Model_Observer
{
    const XML_PATH_PDV_SETTING_DEFAULT_CASHIER  = Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DEFAULT_CASHIER;
    const XML_PATH_PDV_SETTING_DEFAULT_OPERATOR = Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DEFAULT_OPERATOR;
    const XML_PATH_PDV_SETTING_DEFAULT_CUSTOMER = Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DEFAULT_CUSTOMER;

    const XML_PATH_PDV_CASHIER_INCLUDE_ALL_ORDERS = Toluca_PDV_Helper_Data::XML_PATH_PDV_CASHIER_INCLUDE_ALL_ORDERS;
    const XML_PATH_PDV_CASHIER_SHOW_OPERATOR_ORDERS = Toluca_PDV_Helper_Data::XML_PATH_PDV_CASHIER_SHOW_OPERATOR_ORDERS;
    const XML_PATH_PDV_CASHIER_SHOW_PENDING_ORDERS = Toluca_PDV_Helper_Data::XML_PATH_PDV_CASHIER_SHOW_PENDING_ORDERS;
    const XML_PATH_PDV_CASHIER_SHOW_OPERATOR_CARTS = Toluca_PDV_Helper_Data::XML_PATH_PDV_CASHIER_SHOW_OPERATOR_CARTS;
    const XML_PATH_PDV_CASHIER_SHOW_HISTORY_ORDERS = Toluca_PDV_Helper_Data::XML_PATH_PDV_CASHIER_SHOW_HISTORY_ORDERS;
    const XML_PATH_PDV_CASHIER_SHOW_HISTORY_NFES   = Toluca_PDV_Helper_Data::XML_PATH_PDV_CASHIER_SHOW_HISTORY_NFES;
    const XML_PATH_PDV_CASHIER_SHOW_HISTORY_NFCES  = Toluca_PDV_Helper_Data::XML_PATH_PDV_CASHIER_SHOW_HISTORY_NFCES;
    const XML_PATH_PDV_CASHIER_VALIDATE_REMOTE_IP = Toluca_PDV_Helper_Data::XML_PATH_PDV_CASHIER_VALIDATE_REMOTE_IP;

    const XML_PATH_PDV_PAYMENT_METHOD_CASHONDELIVERY = Toluca_PDV_Helper_Data::XML_PATH_PDV_PAYMENT_METHOD_CASHONDELIVERY;
    const XML_PATH_PDV_PAYMENT_METHOD_ALL = Toluca_PDV_Helper_Data::XML_PATH_PDV_PAYMENT_METHOD_ALL;

    public function basicMagentoApiInfo (Varien_Event_Observer $observer)
    {
        $event = $observer->getEvent ();
        $info = $event->getInfo ();

        $receiptPaymentMethod = Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_PDV_RECEIPT_PAYMENT_METHOD);

        $info = array_replace_recursive ($info, array(
            'config' => array(
                'pdv' => array(
                    'setting' => array(
                        'cashier_id'  => Mage::getStoreConfigAsInt (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DEFAULT_CASHIER),
                        'operator_id' => Mage::getStoreConfigAsInt (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DEFAULT_OPERATOR),
                        'customer_id' => Mage::getStoreConfigAsInt (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DEFAULT_CUSTOMER),
                        'dashboard'   => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DASHBOARD),
                        'desktop'     => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_DESKTOP),
                        'preferences' => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_PREFERENCES),
                        'email'       => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_EMAIL),
                        'receipt'     => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_RECEIPT),
                        'sitef'       => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_SITEF),
                        'backup'      => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_SETTING_BACKUP),
                    ),
                    'cashier' => array(
                        'include_all_orders'   => Mage::getStoreConfigFlag (self::XML_PATH_PDV_CASHIER_INCLUDE_ALL_ORDERS),
                        'show_operator_orders' => Mage::getStoreConfigFlag (self::XML_PATH_PDV_CASHIER_SHOW_OPERATOR_ORDERS),
                        'show_pending_orders'  => Mage::getStoreConfigFlag (self::XML_PATH_PDV_CASHIER_SHOW_PENDING_ORDERS),
                        'show_operator_carts'  => Mage::getStoreConfigFlag (self::XML_PATH_PDV_CASHIER_SHOW_OPERATOR_CARTS),
                        'show_history_orders'  => Mage::getStoreConfigFlag (self::XML_PATH_PDV_CASHIER_SHOW_HISTORY_ORDERS),
                        'show_history_nfes'    => Mage::getStoreConfigFlag (self::XML_PATH_PDV_CASHIER_SHOW_HISTORY_NFES),
                        'show_history_nfces'   => Mage::getStoreConfigFlag (self::XML_PATH_PDV_CASHIER_SHOW_HISTORY_NFCES),
                        'validate_remote_ip'   => Mage::getStoreConfigFlag (self::XML_PATH_PDV_CASHIER_VALIDATE_REMOTE_IP),
                    ),
                    'cart' => array(
                        'wait_pending_orders' => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_CART_WAIT_PENDING_ORDERS),
                        'use_unique_id' => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_CART_USE_UNIQUE_ID),
                        'use_product_id' => Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_PDV_CART_USE_PRODUCT_ID),
                        'use_product_okay' => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_CART_USE_PRODUCT_OKAY),
                    ),
                    'comanda' => array(
                        'catch_pending_orders' => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_COMANDA_CATCH_PENDING_ORDERS),
                        'enable_show_customer' => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_COMANDA_ENABLE_SHOW_CUSTOMER),
                        'use_unique_id' => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_COMANDA_USE_UNIQUE_ID),
                    ),
                    'checkout' => array(
                        'wait_pending_orders' => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_CHECKOUT_WAIT_PENDING_ORDERS),
                    ),
                    'receipt' => array(
                        'payment_method' => strlen ($receiptPaymentMethod) > 0 ? explode (',', $receiptPaymentMethod) : array (),
                        'total_percentage' => Mage::getStoreConfigAsFloat (Toluca_PDV_Helper_Data::XML_PATH_PDV_RECEIPT_TOTAL_PERCENTAGE),
                    ),
                    'supervisor' => array(
                        'active'   => Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_SUPERVISOR_ACTIVE),
                        'password' => Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_PDV_SUPERVISOR_PASSWORD),
                    )
                ),
            ),
        ));

        $event->setInfo ($info);
    }

    public function jsonapiCallBefore ($observer)
    {
        $isPdv = Mage::helper ('pdv')->isPDV ();

        if ($isPdv)
        {
            /**
             * getCustomerEmail
             */
            Mage::app ()->getStore ()->setConfig (
                Toluca_PDV_Helper_Data::XML_PATH_DEFAULT_EMAIL_PREFIX, 'pdv'
            );
        }
    }

    public function paymentInfoBlockPrepareSpecificInformation ($observer)
    {
        $isPdv = Mage::helper ('pdv')->isPDV ();

        if ($isPdv)
        {
            $event = $observer->getEvent ();
            $transport = $event->getTransport ();

            $data = $transport->getData();

            foreach ($data as $id => $value)
            {
                $data[$id] = sprintf('<b><u>%s</u></b>', $value);
            }

            $transport->setData($data);
        }
    }

    public function salesQuoteCatalogProductAddAfter (Varien_Event_Observer $observer)
    {
        $event = $observer->getEvent ();
        $item = $event->getItem ();
        $qty = $event->getQty ();
        $quote = $event->getQuote ();

        $quoteIsPDV = $quote->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_IS_PDV);

        if ($quoteIsPDV)
        {
            /*
            $quote->setData (Gamuza_Mobile_Helper_Data::ORDER_ATTRIBUTE_IS_PRINTED, '0')
                ->save()
            ;
            */

            $useUniqueId = Mage::getStoreConfigFlag (Toluca_PDV_Helper_Data::XML_PATH_PDV_CART_USE_UNIQUE_ID);

            if ($useUniqueId == false)
            {
                $quoteItemIsPrinted = $item->getData (Toluca_PDV_Helper_Data::ORDER_ITEM_ATTRIBUTE_IS_PRINTED);
                $quoteItemUniqueId  = $item->getData (Toluca_PDV_Helper_Data::ORDER_ITEM_ATTRIBUTE_UNIQUE_ID);

                if (strcmp ($quoteItemIsPrinted, '2') != 0 && empty ($quoteItemUniqueId))
                {
                    $item->setData (Toluca_PDV_Helper_Data::ORDER_ITEM_ATTRIBUTE_IS_PRINTED, '0')
                        ->setData (Toluca_PDV_Helper_Data::ORDER_ITEM_ATTRIBUTE_QTY_PRINTED, $qty)
                        ->save ()
                    ;
                }
            }
        }
    }

    public function salesOrderPlaceAfter ($observer)
    {
        $event = $observer->getEvent ();
        $order = $event->getOrder();
        $quote = $order->getQuote ();

        $orderIsPdv = boolval ($order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_IS_PDV));

        if ($orderIsPdv)
        {
            $quote->setIsActive (0)->save (); // not_discard

            $orderPdvCashierId = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_CASHIER_ID);

            $cashier = Mage::getModel ('pdv/cashier')->load ($orderPdvCashierId);

            goto __updateSequenceId;
        }

        if (!Mage::getStoreConfigFlag (self::XML_PATH_PDV_CASHIER_INCLUDE_ALL_ORDERS))
        {
            return $this; // cancel
        }

        $orderPdvCashierId  = Mage::getStoreConfig (self::XML_PATH_PDV_SETTING_DEFAULT_CASHIER);
        $orderPdvOperatorId = Mage::getStoreConfig (self::XML_PATH_PDV_SETTING_DEFAULT_OPERATOR);
        $orderPdvCustomerId = Mage::getStoreConfig (self::XML_PATH_PDV_SETTING_DEFAULT_CUSTOMER);

        $cashier = Mage::getModel ('pdv/cashier')->load ($orderPdvCashierId);
        $operator = Mage::getModel ('pdv/operator')->load ($orderPdvOperatorId);
        $customer = Mage::getModel ('customer/customer')->load ($orderPdvCustomerId);

        $history = Mage::getModel ('pdv/history')->load ($cashier->getHistoryId ());

        if (!$history || !$history->getId ())
        {
            throw new Mage_Core_Exception (Mage::helper ('pdv')->__('Requested history was not found.'));
        }

        $order->setIsPdv (true)
            ->setPdvCashierId ($cashier->getId ())
            ->setPdvOperatorId ($operator->getId ())
            ->setPdvHistoryId ($history->getId ())
            ->setPdvCustomerId ($customer->getId ())
            ->save ()
        ;

    __updateSequenceId:

        /*
        $sequenceId = intval ($cashier->getSequenceId ()) + 1;

        $cashier->setSequenceId ($sequenceId)->save ();
        */

        $sequenceId = Mage::helper ('pdv')->getIncrementId ($cashier, 'sequence_id', array ('cashier_id' => $cashier->getId ()));

        $order->setPdvSequenceId ($sequenceId)->save ();
    }

    public function salesOrderInvoicePay ($observer)
    {
        $event   = $observer->getEvent ();
        $invoice = $event->getInvoice ();
        $order   = $invoice->getOrder ();
        $payment = $order->getPayment ();

        $orderIsPdv = boolval ($order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_IS_PDV));

        if (!$orderIsPdv)
        {
            return $this; // cancel
        }

        $orderIsMultiPayment = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_IS_MULTI_PAYMENT);

        if ($orderIsMultiPayment)
        {
            foreach ($order->getSplitPayments () as $split)
            {
                $this->_salesOrderInvoicePayment ($order, $split, true);
            }
        }
        else
        {
            $this->_salesOrderInvoicePayment ($order, $payment);
        }
    }

    public function _salesOrderInvoicePayment ($order, $payment, $split = false)
    {
        $orderPdvCashierId  = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_CASHIER_ID);
        $orderPdvOperatorId = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_OPERATOR_ID);
        $orderPdvCustomerId = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_CUSTOMER_ID);
        $orderPdvHistoryId  = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_HISTORY_ID);
        $orderPdvSequenceId = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_SEQUENCE_ID);
        $orderPdvTableId    = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_TABLE_ID);
        $orderPdvCardId     = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_CARD_ID);

        $amount = $order->getBaseGrandTotal ();

        $cashAmount   = floatval ($payment->getAdditionalInformation('cash_amount'));
        $changeAmount = floatval ($payment->getAdditionalInformation('change_amount'));
        $changeType   = intval ($payment->getAdditionalInformation('change_type'));

        if ($split)
        {
            $amount       = $payment->getAmount ();
            $cashAmount   = $payment->getCashAmount ();
            $changeAmount = $payment->getChangeAmount ();
            $changeType   = $payment->getChangeType ();
        }

        if ($changeType == 1)
        {
            $amount = $cashAmount;
        }

        $cashier = Mage::getModel ('pdv/cashier')->load ($orderPdvCashierId);
        $operator = Mage::getModel ('pdv/operator')->load ($orderPdvOperatorId);
        $customer = Mage::getModel ('customer/customer')->load ($orderPdvCustomerId);
        $history = Mage::getModel ('pdv/history')->load ($orderPdvHistoryId);

        if (!$split || $payment->getIsDefault ())
        {
            $history->setShippingAmount (floatval ($history->getShippingAmount ()) + $order->getBaseShippingAmount ());
        }

        $remoteIp = Mage::helper ('pdv')->getRemoteIp ();
        $userAgent = Mage::helper ('pdv')->getUserAgent ();

        $log = Mage::getModel ('pdv/log')
            ->setTypeId (Toluca_PDV_Helper_Data::LOG_TYPE_ORDER)
            ->setCashierId ($cashier->getId ())
            ->setOperatorId ($operator->getId ())
            ->setHistoryId ($history->getId ())
            ->setSequenceId ($orderPdvSequenceId)
            ->setTableId ($orderPdvTableId)
            ->setCardId ($orderPdvCardId)
            ->setCustomerId ($customer->getId ())
            ->setQuoteId ($order->getQuoteId ())
            ->setOrderId ($order->getId ())
            ->setOrderIncrementId ($order->getIncrementId ())
            ->setShippingMethod ($order->getShippingMethod ())
            ->setPaymentMethod ($payment->getMethod ())
            ->setSubtotalAmount ($order->getBaseSubtotal ())
            ->setShippingAmount ($order->getBaseShippingAmount ())
            ->setTotalAmount ($amount)
            ->setMessage (
                $changeType == 1
                ? Mage::helper ('pdv')->__('Money Amount')
                : Mage::helper ('pdv')->__('Order Amount')
            )
            ->setCreatedAt (date ('c'))
            ->setRemoteIp ($remoteIp)
            ->setUserAgent ($userAgent)
            ->save ()
        ;

        $paymentMethod = Mage::getStoreConfig (self::XML_PATH_PDV_PAYMENT_METHOD_CASHONDELIVERY);

        if (!strcmp ($payment->getMethod (), $paymentMethod))
        {
            $log = Mage::getModel ('pdv/log')
                ->setTypeId (Toluca_PDV_Helper_Data::LOG_TYPE_ORDER)
                ->setCashierId ($cashier->getId ())
                ->setOperatorId ($operator->getId ())
                ->setHistoryId ($history->getId ())
                ->setSequenceId ($orderPdvSequenceId)
                ->setTableId ($orderPdvTableId)
                ->setCardId ($orderPdvCardId)
                ->setCustomerId ($customer->getId ())
                ->setQuoteId ($order->getQuoteId ())
                ->setOrderId ($order->getId ())
                ->setOrderIncrementId ($order->getIncrementId ())
                ->setShippingMethod ($order->getShippingMethod ())
                ->setPaymentMethod ($payment->getMethod ())
                ->setShippingAmount ($order->getBaseShippingAmount ())
                ->setTotalAmount (- $changeAmount)
                ->setMessage (Mage::helper ('pdv')->__('Change Amount'))
                ->setCreatedAt (date ('c'))
                ->setRemoteIp ($remoteIp)
                ->setUserAgent ($userAgent)
                ->save ()
            ;

            $history->setMoneyAmount (floatval ($history->getMoneyAmount ()) + $amount)
                ->setChangeAmount (floatval ($history->getChangeAmount ()) + (- $changeAmount))
                ->setUpdatedAt (date ('c'))
                ->save ()
            ;
        }
        else
        {
            $paymentAllMethods = Mage::getStoreConfig (self::XML_PATH_PDV_PAYMENT_METHOD_ALL);

            foreach ($paymentAllMethods as $code => $value)
            {
                if (!strcmp ($payment->getMethod (), $value))
                {
                    $fieldAmount = sprintf ('%s_amount', $code);

                    $historyAmount = floatval ($history->getData ($fieldAmount));

                    $history->setData ($fieldAmount, $historyAmount + $amount)
                        ->setUpdatedAt (date ('c'))
                        ->save ()
                    ;

                    break;
                }
            }
        }
    }

    public function salesOrderCreditmemoRefund ($observer)
    {
        $event      = $observer->getEvent ();
        $creditmemo = $event->getCreditmemo ();
        $order      = $creditmemo->getOrder ();
        $payment    = $order->getPayment ();

        $orderIsPdv = boolval ($order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_IS_PDV));

        if (!$orderIsPdv)
        {
            return $this; // cancel
        }

        $orderPdvCashierId  = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_CASHIER_ID);
        $orderPdvOperatorId = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_OPERATOR_ID);
        $orderPdvCustomerId = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_CUSTOMER_ID);
        $orderPdvHistoryId  = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_HISTORY_ID);
        $orderPdvSequenceId = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_SEQUENCE_ID);
        $orderPdvTableId    = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_TABLE_ID);
        $orderPdvCardId     = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_CARD_ID);

        $amount = $order->getBaseGrandTotal ();

        $cashier = Mage::getModel ('pdv/cashier')->load ($orderPdvCashierId);
        $operator = Mage::getModel ('pdv/operator')->load ($orderPdvOperatorId);
        $customer = Mage::getModel ('customer/customer')->load ($orderPdvCustomerId);
        $history = Mage::getModel ('pdv/history')->load ($orderPdvHistoryId);

        $history->setShippingAmount (floatval ($history->getShippingAmount ()) + $order->getBaseShippingAmount ());

        $remoteIp = Mage::helper ('pdv')->getRemoteIp ();
        $userAgent = Mage::helper ('pdv')->getUserAgent ();

        $log = Mage::getModel ('pdv/log')
            ->setTypeId (Toluca_PDV_Helper_Data::LOG_TYPE_REFUND)
            ->setCashierId ($cashier->getId ())
            ->setOperatorId ($operator->getId ())
            ->setHistoryId ($history->getId ())
            ->setSequenceId ($orderPdvSequenceId)
            ->setTableId ($orderPdvTableId)
            ->setCardId ($orderPdvCardId)
            ->setCustomerId ($customer->getId ())
            ->setQuoteId ($order->getQuoteId ())
            ->setOrderId ($order->getId ())
            ->setOrderIncrementId ($order->getIncrementId ())
            ->setShippingMethod ($order->getShippingMethod ())
            ->setPaymentMethod ($payment->getMethod ())
            ->setSubtotalAmount ($order->getBaseSubtotal ())
            ->setShippingAmount ($order->getBaseShippingAmount ())
            ->setTotalAmount (- $amount)
            ->setMessage (Mage::helper ('pdv')->__('Refund Amount'))
            ->setCreatedAt (date ('c'))
            ->setRemoteIp ($remoteIp)
            ->setUserAgent ($userAgent)
            ->save ()
        ;

        $historyAmount = floatval ($history->getRefundAmount ());

        $history->setRefundAmount ($historyAmount - $amount)
            ->setUpdatedAt (date ('c'))
            ->save ()
        ;
    }

    public function installInstallerFinishAfter ($observer)
    {
        $apiUser = Mage::getModel ('api/user')->loadByUsername (Toluca_PDV_Helper_Data::PDV_API_USER);

        if ($apiUser && $apiUser->getId ())
        {
            $apiUser->getResource()->save($apiUser->setIsSystem(true));
        }
    }

    public function mobileCartOrderApiCreateAfter (Varien_Event_Observer $observer)
    {
        $event = $observer->getEvent ();
        $order = $event->getOrder ();
        $result = $event->getResult ();

        if (!Mage::helper ('core')->isModuleEnabled ('Gamuza_Brazil'))
        {
            return $this;
        }

        $paymentMethod   = Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_PDV_RECEIPT_PAYMENT_METHOD);
        $totalPercentage = Mage::getStoreConfigAsFloat (Toluca_PDV_Helper_Data::XML_PATH_PDV_RECEIPT_TOTAL_PERCENTAGE);

        $paymentMethod = array_map ('trim', explode (',', $paymentMethod));

        if (empty ($paymentMethod) || $totalPercentage <= 0)
        {
            return $this;
        }

        $orderPaymentTable = Mage::getSingleton ('core/resource')->getTableName ('sales/order_payment');

        $timezone = new DateTimeZone (
            Mage::getStoreConfig (Mage_Core_Model_Locale::XML_PATH_DEFAULT_TIMEZONE)
        );

        $from = new DateTime ('first day of this month 00:00:00', $timezone);
        $to   = new DateTime ('first day of next month 00:00:00', $timezone);

        $utc = new DateTimeZone ('UTC');

        $from->setTimezone ($utc);
        $to->setTimezone ($utc);

        $collection = Mage::getModel ('sales/order')->getCollection ();

        $collection->getSelect ()
            ->joinInner (
                array ('sfop' => $orderPaymentTable),
                'sfop.parent_id = main_table.entity_id',
                array (
                    'payment_method' => 'method',
                )
            )
            ->where ('sfop.method IN (?)', $paymentMethod)
            ->where ('main_table.created_at >= ?', $from->format ('Y-m-d H:i:s'))
            ->where ('main_table.created_at < ?', $to->format ('Y-m-d H:i:s'))
            ->reset (Zend_Db_Select::COLUMNS)
            ->columns (array (
                'sum_grand_total' => 'SUM(base_grand_total)',
            ))
        ;

        $orderAmount = floatval ($collection->getFirstItem ()->getData ('sum_grand_total'));

        $collection = Mage::getModel ('brazil/nfce')->getCollection ()
            ->addOrderInfo ()
            ->addFieldToFilter ('status', Gamuza_Brazil_Helper_Data::NFE_STATUS_AUTHORIZED)
        ;

        $collection->getSelect ()
            ->joinInner (
                array ('sfop' => $orderPaymentTable),
                'sfop.parent_id = main_table.order_id',
                array (
                    'payment_method' => 'method',
                )
            )
            ->where ('sfop.method IN (?)', $paymentMethod)
            ->where ('main_table.created_at >= ?', $from->format ('Y-m-d H:i:s'))
            ->where ('main_table.created_at < ?', $to->format ('Y-m-d H:i:s'))
            ->reset (Zend_Db_Select::COLUMNS)
            ->columns (array (
                'sum_grand_total' => 'SUM(base_grand_total)',
            ))
        ;

        $totalAmount = floatval ($collection->getFirstItem ()->getData ('sum_grand_total'));

        $result ['brazil_nfce'] = array(
            'order_amount' => $orderAmount,
            'total_amount' => $totalAmount,
            'total_percentage' => $orderAmount > 0 && $totalAmount > 0
                ? ($totalAmount / $orderAmount) * 100 : 0.00,
        );

        $event->setResult ($result);
    }

    public function mobileOrderApiDraftBefore ($observer)
    {
        $event = $observer->getEvent ();
        $type  = $event->getType ();
        $order = $event->getOrder ();
        $item  = $event->getItem ();
        $nfce  = $event->getNfce ();
        $sitef = $event->getSitef ();

        $orderIsPdv = boolval ($order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_IS_PDV));

        if (!$orderIsPdv)
        {
            return $this; // cancel
        }

        $orderPdvCashierId  = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_CASHIER_ID);
        $orderPdvOperatorId = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_OPERATOR_ID);
        $orderPdvCustomerId = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_CUSTOMER_ID);
        $orderPdvHistoryId  = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_HISTORY_ID);
        $orderPdvSequenceId = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_SEQUENCE_ID);
        $orderPdvTableId    = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_TABLE_ID);
        $orderPdvCardId     = $order->getData (Toluca_PDV_Helper_Data::ORDER_ATTRIBUTE_PDV_CARD_ID);

        $cashier = Mage::getModel ('pdv/cashier')->load ($orderPdvCashierId);
        $operator = Mage::getModel ('pdv/operator')->load ($orderPdvOperatorId);
        $customer = Mage::getModel ('customer/customer')->load ($orderPdvCustomerId);
        $history = Mage::getModel ('pdv/history')->load ($orderPdvHistoryId);

        $remoteIp = Mage::helper ('pdv')->getRemoteIp ();
        $userAgent = Mage::helper ('pdv')->getUserAgent ();
        $printerId = Mage::helper ('pdv')->getPrinterId ();
        $printerName = Mage::helper ('pdv')->getPrinterName ();

        $print = Mage::getModel ('pdv/print')
            ->setTypeId ($type)
            ->setCustomerId ($customer->getId ())
            ->setHistoryId ($history->getId ())
            ->setSequenceId ($orderPdvSequenceId)
            ->setTableId ($orderPdvTableId)
            ->setCardId ($orderPdvCardId)
            ->setCashierId ($cashier->getId ())
            ->setOperatorId ($operator->getId ())
            ->setRemoteIp ($remoteIp)
            ->setUserAgent ($userAgent)
            ->setPrinterId ($printerId)
            ->setPrinterName ($printerName)
            ->setCreatedAt (date ('c'))
            ->save ()
        ;

        if ($order->getQuoteId () > 0)
        {
            $print->setOrderId ($order->getId ())
                ->setQuoteId ($order->getQuoteId ())
                ->setUpdatedAt (date ('c'))
            ;
        }
        else
        {
            $print->setQuoteId ($order->getId ())
                ->setQuoteIsComanda ($order->getIsComanda ())
                ->setUpdatedAt (date ('c'))
            ;
        }

        if ($order && $order->getId () > 0)
        {
            $skus = array_map (function ($itemOrder) {
                return $itemOrder->getSku ();
            }, $order->getAllItems ());

            $print->setSkusList (implode (',', $skus))
                ->setUpdatedAt (date ('c'))
            ;
        }

        if ($item && $item->getId () > 0)
        {
            $printerId = intval ($item->getPrinterId ());
            // $printerName = $item->getPrinterName ();

            $print->setItemId ($item->getId ())
                ->setProductId ($item->getProductId ())
                ->setPrinterId ($printerId)
                // ->setPrinterName ($printerName)
                ->setUpdatedAt (date ('c'))
            ;
        }

        if ($nfce && $nfce->getId () > 0)
        {
            $print->setNfceId ($nfce->getId ())
                ->setUpdatedAt (date ('c'))
            ;
        }

        if ($sitef && $sitef->getId () > 0)
        {
            $print->setSitefId ($sitef->getId ())
                ->setUpdatedAt (date ('c'))
            ;
        }

        $print->save ();
    }
}

