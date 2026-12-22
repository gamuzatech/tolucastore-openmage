<?php
/**
 * @package     Toluca_PDV
 * @copyright   Copyright (c) 2022 Gamuza Technologies (http://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

class Toluca_PDV_Helper_Data extends Mage_Core_Helper_Abstract
{
    const PDV_API_USER  = 'tolucastorepdv';
    const PDV_API_NAME  = 'Toluca Store PDV';
    const PDV_API_EMAIL = 'pdv@toluca.com.br';

    const CASHIER_TABLE  = 'toluca_pdv_cashier';
    const OPERATOR_TABLE = 'toluca_pdv_operator';
    const HISTORY_TABLE  = 'toluca_pdv_history';
    const LOG_TABLE      = 'toluca_pdv_log';
    const PRINT_TABLE    = 'toluca_pdv_print';

    const ORDER_ATTRIBUTE_IS_COMANDA       = 'is_comanda';
    const ORDER_ATTRIBUTE_IS_COMANDA_ALERT = 'is_comanda_alert';
    const ORDER_ATTRIBUTE_IS_COMANDA_BILL  = 'is_comanda_bill';
    const ORDER_ATTRIBUTE_IS_MULTI_PAYMENT = 'is_multi_payment';
    const ORDER_ATTRIBUTE_IS_SUPER_MODE = 'is_super_mode';
    const ORDER_ATTRIBUTE_IS_PDV = 'is_pdv';
    const ORDER_ATTRIBUTE_PDV_CASHIER_ID  = 'pdv_cashier_id';
    const ORDER_ATTRIBUTE_PDV_OPERATOR_ID = 'pdv_operator_id';
    const ORDER_ATTRIBUTE_PDV_CUSTOMER_ID = 'pdv_customer_id';
    const ORDER_ATTRIBUTE_PDV_CUSTOMER_EMAIL = 'pdv_customer_email';
    const ORDER_ATTRIBUTE_PDV_HISTORY_ID  = 'pdv_history_id';
    const ORDER_ATTRIBUTE_PDV_SEQUENCE_ID = 'pdv_sequence_id';
    const ORDER_ATTRIBUTE_PDV_TABLE_ID    = 'pdv_table_id';
    const ORDER_ATTRIBUTE_PDV_CARD_ID     = 'pdv_card_id';

    const ORDER_ITEM_ATTRIBUTE_CUSTOM_WEIGHT  = 'custom_weight';
    const ORDER_ITEM_ATTRIBUTE_IS_PRINTED = 'is_printed';
    const ORDER_ITEM_ATTRIBUTE_PRINTER_ID = 'printer_id';
    const ORDER_ITEM_ATTRIBUTE_QTY_PRINTED = 'qty_printed';
    const ORDER_ITEM_ATTRIBUTE_UNIQUE_ID  = 'unique_id';

    const ORDER_STATUS_PENDING = 'pending';

    const BALANCE_TYPE_NONE   = 'none';
    const BALANCE_TYPE_FILE   = 'file';
    const BALANCE_TYPE_RAW    = 'raw';
    const BALANCE_TYPE_SERIAL = 'serial';
    const BALANCE_TYPE_TCP    = 'tcp';

    const CASHIER_STATUS_CLOSED = 0;
    const CASHIER_STATUS_OPENED = 1;

    const LOG_TYPE_OPEN      = 'open';
    const LOG_TYPE_REINFORCE = 'reinforce';
    const LOG_TYPE_BLEED     = 'bleed';
    const LOG_TYPE_MONEY     = 'money';
    const LOG_TYPE_CHANGE    = 'change';
    const LOG_TYPE_ORDER     = 'order';
    const LOG_TYPE_REFUND    = 'refund';
    const LOG_TYPE_CLOSE     = 'close';

    const PRINT_TYPE_DRAFT   = 'draft';
    const PRINT_TYPE_KITCHEN = 'kitchen';
    const PRINT_TYPE_MESSENGER = 'messenger';
    const PRINT_TYPE_CASHIER = 'cashier';
    const PRINT_TYPE_NFCE    = 'nfce';
    const PRINT_TYPE_SITEF_PINPAD_CASHIER  = 'sitef_pinpad_cashier';
    const PRINT_TYPE_SITEF_PINPAD_CUSTOMER = 'sitef_pinpad_customer';

    const XML_PATH_GENERAL_STORE_INFORMATION_CODE = 'general/store_information/code';
    const XML_PATH_GENERAL_STORE_INFORMATION_NAME = 'general/store_information/name';
    const XML_PATH_GENERAL_STORE_INFORMATION_LOGO = 'general/store_information/logo';

    const XML_PATH_DEFAULT_EMAIL_PREFIX = 'customer/create_account/email_prefix';

    const XML_PATH_PDV_SETTING_DEFAULT_CASHIER  = 'pdv/setting/cashier_id';
    const XML_PATH_PDV_SETTING_DEFAULT_OPERATOR = 'pdv/setting/operator_id';
    const XML_PATH_PDV_SETTING_DEFAULT_CUSTOMER = 'pdv/setting/customer_id';

    const XML_PATH_PDV_SETTING_DASHBOARD   = 'pdv/setting/dashboard';
    const XML_PATH_PDV_SETTING_DESKTOP     = 'pdv/setting/desktop';
    const XML_PATH_PDV_SETTING_PREFERENCES = 'pdv/setting/preferences';
    const XML_PATH_PDV_SETTING_EMAIL       = 'pdv/setting/email';
    const XML_PATH_PDV_SETTING_RECEIPT     = 'pdv/setting/receipt';
    const XML_PATH_PDV_SETTING_SITEF       = 'pdv/setting/sitef';
    const XML_PATH_PDV_SETTING_BACKUP      = 'pdv/setting/backup';

    const XML_PATH_PDV_CASHIER_INCLUDE_ALL_ORDERS = 'pdv/cashier/include_all_orders';
    const XML_PATH_PDV_CASHIER_SHOW_OPERATOR_ORDERS = 'pdv/cashier/show_operator_orders';
    const XML_PATH_PDV_CASHIER_SHOW_PENDING_ORDERS = 'pdv/cashier/show_pending_orders';
    const XML_PATH_PDV_CASHIER_SHOW_OPERATOR_CARTS = 'pdv/cashier/show_operator_carts';
    const XML_PATH_PDV_CASHIER_CATCH_PENDING_ORDERS = 'pdv/cashier/catch_pending_orders';
    const XML_PATH_PDV_CASHIER_SHOW_HISTORY_ORDERS = 'pdv/cashier/show_history_orders';
    const XML_PATH_PDV_CASHIER_SHOW_HISTORY_NFES  = 'pdv/cashier/show_history_nfes';
    const XML_PATH_PDV_CASHIER_SHOW_HISTORY_NFCES = 'pdv/cashier/show_history_nfces';
    const XML_PATH_PDV_CASHIER_VALIDATE_REMOTE_IP = 'pdv/cashier/validate_remote_ip';
    const XML_PATH_PDV_CASHIER_ALLOW_NEGATIVE_FLOW = 'pdv/cashier/allow_negative_flow';
    const XML_PATH_PDV_CASHIER_ALLOW_BROKEN_FLOW = 'pdv/cashier/allow_broken_flow';

    const XML_PATH_PDV_CART_WAIT_PENDING_ORDERS = 'pdv/cart/wait_pending_orders';
    const XML_PATH_PDV_CART_USE_UNIQUE_ID = 'pdv/cart/use_unique_id';
    const XML_PATH_PDV_CART_USE_PRODUCT_ID = 'pdv/cart/use_product_id';
    const XML_PATH_PDV_CART_USE_PRODUCT_OKAY = 'pdv/cart/use_product_okay';

    const XML_PATH_PDV_COMANDA_CATCH_PENDING_ORDERS = 'pdv/comanda/catch_pending_orders';
    const XML_PATH_PDV_COMANDA_ENABLE_SHOW_CUSTOMER = 'pdv/comanda/enable_show_customer';
    const XML_PATH_PDV_COMANDA_USE_UNIQUE_ID = 'pdv/comanda/use_unique_id';

    const XML_PATH_PDV_CHECKOUT_WAIT_PENDING_ORDERS = 'pdv/checkout/wait_pending_orders';

    const XML_PATH_PDV_PAYMENT_METHOD_CASHONDELIVERY = 'pdv/payment_method/money';

    const XML_PATH_PDV_PAYMENT_METHOD_ALL = 'pdv/payment_method';

    const XML_PATH_PDV_RECEIPT_PAYMENT_METHOD = 'pdv/receipt/payment_method';
    const XML_PATH_PDV_RECEIPT_TOTAL_PERCENTAGE = 'pdv/receipt/total_percentage';

    const XML_PATH_PDV_SUPERVISOR_ACTIVE   = 'pdv/supervisor/active';
    const XML_PATH_PDV_SUPERVISOR_PASSWORD = 'pdv/supervisor/password';

    const XML_PATH_PDV_BALANCE_TYPE     = 'pdv/balance/type';
    const XML_PATH_PDV_BALANCE_DEVICE   = 'pdv/balance/device';
    const XML_PATH_PDV_BALANCE_IP       = 'pdv/balance/ip';
    const XML_PATH_PDV_BALANCE_PORT     = 'pdv/balance/port';
    const XML_PATH_PDV_BALANCE_ATTEMPTS = 'pdv/balance/attempts';
    const XML_PATH_PDV_BALANCE_TIMEOUT  = 'pdv/balance/timeout';

    public function getTotals (Mage_Adminhtml_Block_Widget_Grid $grid)
    {
        $fieldsTotals = $grid->_fieldsTotals;

        foreach ($grid->getCollection () as $cashier)
        {
            foreach ($fieldsTotals as $id => $value)
            {
                $fieldsTotals [$id] += floatval ($cashier->getData ($id));
            }
        }

        $object = new Varien_Object ();
        $object->addData ($fieldsTotals);

        return $object;
    }

    public function getCustomerEmail ($customerId)
    {
        $customerPrefix = Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_DEFAULT_EMAIL_PREFIX);
        $customerDomain = Mage::getStoreConfig (Mage_Customer_Model_Customer::XML_PATH_DEFAULT_EMAIL_DOMAIN);

        $customerCode = intval ($customerId) > 0 ? hash ('crc32b', $customerId) : $customerId;

        return sprintf ('%s+%s@%s', $customerPrefix, $customerCode, $customerDomain);
    }

    public function getRemoteIp ()
    {
        return $_SERVER ['HTTP_X_REMOTE_IP'] ?? $_SERVER ['HTTP_X_LOCAL_IP']
            ?? Mage::helper ('core/http')->getRemoteAddr (false);
    }

    public function getUserAgent ()
    {
        return $_SERVER ['HTTP_X_USER_AGENT']
            ?? Mage::helper ('core/http')->getHttpUserAgent (false);
    }

    public function getPrinterId ()
    {
        return intval ($_SERVER ['HTTP_X_PRINTER_ID']);
    }

    public function getPrinterName ()
    {
        return $_SERVER ['HTTP_X_PRINTER_NAME'];
    }

    public function getIncrementId ($cashier, $field, $contents = null)
    {
        $cashierId = $cashier->getId();

        $filename = sprintf (
            '%s%s%s_%s_get_%s.lock',
            Mage::app ()->getConfig ()->getVarDir ('locks'),
            DS, 'cashier', $cashierId, $field
        );

        $fp = fopen ($filename, 'a');

        flock  ($fp, LOCK_EX);
        fwrite ($fp, sprintf ('%s: %s%s', date ('c'), json_encode ($contents), PHP_EOL));

        $cashier = Mage::getModel ('pdv/cashier')->load ($cashierId);
        $value = $cashier->getData ($field);
        $result = intval ($value) + 1;

        fwrite ($fp, sprintf ('%s: %s%s', date ('c'), json_encode (array ($field => $result)), PHP_EOL));

        $cashier->setData ($field, $result)->save ();

        flock  ($fp, LOCK_UN);
        fclose ($fp);

        return $result;
    }

    public function isPDV ()
    {
        return strpos ($_SERVER ['HTTP_USER_AGENT'], 'TolucaStorePDV') !== false;
    }

    public function isGzip ($filename)
    {
        $file = gzopen ($filename, 'r');

        if (!$file)
        {
            return false;
        }

        $result = gzread ($file, 4096);

        gzclose ($file);

        return $result !== false;
    }
}

