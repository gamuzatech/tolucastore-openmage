<?php
/**
 * @package     Gamuza_Basic
 * @copyright   Copyright (c) 2016 Gamuza Technologies (http://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

class Gamuza_Basic_Helper_Data extends Mage_Core_Helper_Abstract
{
    const DESKTOP_ADMIN_USER  = 'tolucastoredesktop';
    const DESKTOP_ADMIN_NAME  = 'Toluca Store Desktop';
    const DESKTOP_ADMIN_EMAIL = 'desktop@toluca.com.br';

    const DESKTOP_API_USER  = 'tolucastoredesktop';
    const DESKTOP_API_NAME  = 'Toluca Store Desktop';
    const DESKTOP_API_EMAIL = 'desktop@toluca.com.br';

    const BASIC_ORDER_DRAFT_TABLE   = 'basic_order_draft';
    const BASIC_ORDER_SERVICE_TABLE = 'basic_order_service';
    const BASIC_ORDER_PAYMENT_TABLE = 'basic_order_payment';

    const CATEGORY_ATTRIBUTE_INCLUDE_IN_HOME = 'include_in_home';
    const CATEGORY_ATTRIBUTE_CODE = 'code';
    const CATEGORY_ATTRIBUTE_SKU = 'sku';

    const CUSTOMER_ATTRIBUTE_CODE = 'code';
    const CUSTOMER_ATTRIBUTE_CELLPHONE = 'cellphone';
    const CUSTOMER_ATTRIBUTE_IS_ACTIVE = 'is_active';
    const CUSTOMER_ATTRIBUTE_SECONDARY_NAME = 'secondary_name';

    const CUSTOMER_ADDRESS_ATTRIBUTE_CELLPHONE = 'cellphone';

    const CUSTOMER_GROUP_ATTRIBUTE_NAME = 'name';
    const CUSTOMER_GROUP_ATTRIBUTE_IS_SYSTEM = 'is_system';

    const CUSTOMER_GROUP_NOT_LOGGED_IN = 0;
    const CUSTOMER_GROUP_GENERAL = 1;
    const CUSTOMER_GROUP_WHOLESALE = 2;
    const CUSTOMER_GROUP_RETAILER = 3;
    const CUSTOMER_GROUP_SUPPLIER = 4;
    const CUSTOMER_GROUP_MANUFACTURER = 5;
    const CUSTOMER_GROUP_DISTRIBUTER = 6;
    const CUSTOMER_GROUP_SELLER = 7;
    const CUSTOMER_GROUP_RESELLER = 8;

    const CUSTOMER_GENDER_MALE   = 1;
    const CUSTOMER_GENDER_FEMALE = 2;

    const QUOTE_ATTRIBUTE_IS_DRAFT = 'is_draft';
    const QUOTE_ATTRIBUTE_DRAFT_ID = 'draft_id';

    const ORDER_ATTRIBUTE_IS_APP = 'is_app';
    const ORDER_ATTRIBUTE_IS_BOT = 'is_bot';
    const ORDER_ATTRIBUTE_IS_PDV = 'is_pdv';
    const ORDER_ATTRIBUTE_IS_COMANDA = 'is_comanda';
    const ORDER_ATTRIBUTE_IS_SERVICE = 'is_service';
    const ORDER_ATTRIBUTE_IS_AGE_GATE = 'is_age_gate';
    const ORDER_ATTRIBUTE_IS_MULTI_PAYMENT = 'is_multi_payment';
    const ORDER_ATTRIBUTE_IS_PRINTED  = 'is_printed';
    const ORDER_ATTRIBUTE_IS_WEIGHTED = 'is_weighted';

    const ORDER_ATTRIBUTE_CUSTOMER_CELLPHONE = 'customer_cellphone';
    const ORDER_ATTRIBUTE_WAITER_NAME = 'waiter_name';
    const ORDER_ATTRIBUTE_PRINTER_ID = 'printer_id';

    const ORDER_ITEM_ATTRIBUTE_ORIGINAL_BASE_PRICE = 'original_base_price';
    const ORDER_ITEM_ATTRIBUTE_CUSTOM_WEIGHT = 'custom_weight';
    const ORDER_ITEM_ATTRIBUTE_GTIN = 'gtin';
    const ORDER_ITEM_ATTRIBUTE_IS_AGE_GATE = 'is_age_gate';
    const ORDER_ITEM_ATTRIBUTE_IS_PRINTED = 'is_printed';
    const ORDER_ITEM_ATTRIBUTE_PRINTER_ID = 'printer_id';
    const ORDER_ITEM_ATTRIBUTE_QTY_PRINTED = 'qty_printed';
    const ORDER_ITEM_ATTRIBUTE_UNIQUE_ID = 'unique_id';

    const PAYMENT_ATTRIBUTE_DEFERRED_INSTALLMENTS_QTY = 'deferred_installments_qty';
    const PAYMENT_ATTRIBUTE_DEFERRED_INTERVAL_DAYS    = 'deferred_interval_days';
    const PAYMENT_ATTRIBUTE_DEFERRED_FIRST_DUE_DAYS   = 'deferred_first_due_days';
    const PAYMENT_ATTRIBUTE_DEFERRED_FEE_PERCENTAGE   = 'deferred_fee_percentage';
    const PAYMENT_ATTRIBUTE_DEFERRED_FEE_AMOUNT       = 'deferred_fee_amount';

    const ORDER_SUFFIX_APP    = 'APP';
    const ORDER_SUFFIX_BOT    = 'BOT';
    const ORDER_SUFFIX_PDV    = 'PDV';
    const ORDER_SUFFIX_ADMIN  = 'ADMIN';
    const ORDER_SUFFIX_STORE  = 'STORE';
    const ORDER_SUFFIX_OTHER  = 'OTHER';
    const ORDER_SUFFIX_COMANDA = 'COMANDA';

    const PRODUCT_ATTRIBUTE_BRAND = 'brand';
    const PRODUCT_ATTRIBUTE_CODE = 'code';
    const PRODUCT_ATTRIBUTE_COLOR = 'color';
    const PRODUCT_ATTRIBUTE_MANUFACTURER = 'manufacturer';
    const PRODUCT_ATTRIBUTE_PRINTER_ID = 'printer_id';
    const PRODUCT_ATTRIBUTE_PRINTING = 'printing';
    const PRODUCT_ATTRIBUTE_SIZE = 'size';
    const PRODUCT_ATTRIBUTE_GTIN = 'gtin';
    const PRODUCT_ATTRIBUTE_AGE_GATE = 'age_gate';
    const PRODUCT_ATTRIBUTE_BALANCE_ITEM = 'balance_item';
    const PRODUCT_ATTRIBUTE_BALANCE_WEIGHT = 'balance_weight';
    const PRODUCT_ATTRIBUTE_EXPIRED_AT = 'expired_at';
    const PRODUCT_ATTRIBUTE_FREE_SHIPPING = 'free_shipping';
    const PRODUCT_ATTRIBUTE_OFFER_TYPE = 'offer_type';
    const PRODUCT_ATTRIBUTE_PRICE_TYPE   = 'price_type';
    const PRODUCT_ATTRIBUTE_SKU_POSITION = 'sku_position';
    const PRODUCT_ATTRIBUTE_WEEKDAY_IDS = 'weekday_ids';

    const PRODUCT_ATTRIBUTE_CUSTOMER_OF_SUPPLIER = 'customer_of_supplier';
    const PRODUCT_ATTRIBUTE_CUSTOMER_OF_MANUFACTURER = 'customer_of_manufacturer';
    const PRODUCT_ATTRIBUTE_CUSTOMER_OF_DISTRIBUTER = 'customer_of_distributer';
    const PRODUCT_ATTRIBUTE_CUSTOMER_OF_SELLER = 'customer_of_seller';
    const PRODUCT_ATTRIBUTE_CUSTOMER_OF_RESELLER = 'customer_of_reseller';

    const PRODUCT_PRICE_VIEW_PRICE_RANGE    = 0;
    const PRODUCT_PRICE_VIEW_AS_LOW_AS      = 1;
    const PRODUCT_PRICE_VIEW_AS_HIGH_AS     = 2;
    const PRODUCT_PRICE_VIEW_AS_LOW_AS_ONE  = 3;
    const PRODUCT_PRICE_VIEW_AS_HIGH_AS_ONE = 4;
    const PRODUCT_PRICE_VIEW_PRICE_STATIC   = 5;
    const PRODUCT_PRICE_VIEW_PRICE_AVERAGE  = 6;

    const ORDER_STATUS_PENDING   = 'pending';
    const ORDER_STATUS_PREPARING = 'preparing';
    const ORDER_STATUS_PAID      = 'paid';
    const ORDER_STATUS_SHIPPED   = 'shipped';
    const ORDER_STATUS_DELIVERED = 'delivered';
    const ORDER_STATUS_REFUNDED  = 'refunded';

    const OFFER_TYPE_CLEARANCE = 'clearance';
    const OFFER_TYPE_LIGHTNING = 'lightning';

    const SALES_RULE_ATTRIBUTE_WEEKDAY_IDS = 'weekday_ids';

    const STORE_DEFAULT_EMAIL_PREFIX = 'store';

    const SQL_PT_BR = 'pt_BR' . DS . 'sql' . DS . 'sql_pt_br_19_utf8.txt';

    const XML_PATH_GENERAL_STORE_INFORMATION_TAXVAT  = 'general/store_information/taxvat';
    const XML_PATH_GENERAL_STORE_INFORMATION_COMPANY = 'general/store_information/company';
    const XML_PATH_GENERAL_STORE_INFORMATION_NAME    = 'general/store_information/name';
    const XML_PATH_GENERAL_STORE_INFORMATION_LOGO    = 'general/store_information/logo';
    const XML_PATH_GENERAL_STORE_INFORMATION_PHONE   = 'general/store_information/phone';
    const XML_PATH_GENERAL_STORE_INFORMATION_HOURS   = 'general/store_information/hours';

    const XML_PATH_GENERAL_STORE_INFORMATION_FREE_SHIPPING = 'general/store_information/free_shipping';
    const XML_PATH_GENERAL_STORE_INFORMATION_SHORT_DESCRIPTION = 'general/store_information/short_description';

    const XML_PATH_CATALOG_FRONTEND_LIST_RANDOM = 'catalog/frontend/list_random';

    const XML_PATH_CATALOG_PRODUCT_ALLOW_COMMENT = 'catalog/product/allow_comment';
    const XML_PATH_CATALOG_PRODUCT_BUNDLE_PRICE = 'catalog/product/bundle_price';
    const XML_PATH_CATALOG_PRODUCT_BUNDLE_OPTION_SELECT_PRICE = 'catalog/product/bundle_option_select_price';
    const XML_PATH_CATALOG_PRODUCT_CUSTOM_OPTIONS = 'catalog/product/custom_options';

    const XML_PATH_CHECKOUT_OPTIONS_GUEST_CHECKOUT = 'checkout/options/guest_checkout';
    const XML_PATH_CHECKOUT_OPTIONS_GUEST_SELECTED = 'checkout/options/guest_selected';
    const XML_PATH_CHECKOUT_OPTIONS_REGISTER_SELECTED = 'checkout/options/register_selected';
    const XML_PATH_CHECKOUT_OPTIONS_CUSTOMER_MUST_BE_LOGGED = 'checkout/options/customer_must_be_logged';

    const XML_PATH_NEWSLETTER_SCHEDULED_SEND_COUNT_OF_QUEUE         = 'newsletter/scheduled_send/count_of_queue';
    const XML_PATH_NEWSLETTER_SCHEDULED_SEND_COUNT_OF_SUBSCRIPTIONS = 'newsletter/scheduled_send/count_of_subscriptions';

    const XML_PATH_PAYMENT_BASIC_DEFERRED_PAYMENT_FEE_PERCENTAGE = 'payment/basic_deferred_payment/fee_percentage';

    const XML_PATH_SALES_MINIMUM_AGE_ACTIVE        = 'sales/minimum_age/active';
    const XML_PATH_SALES_MINIMUM_AGE_AMOUNT        = 'sales/minimum_age/amount';
    const XML_PATH_SALES_MINIMUM_AGE_DESCRIPTION   = 'sales/minimum_age/description';
    const XML_PATH_SALES_MINIMUM_AGE_ERROR_MESSAGE = 'sales/minimum_age/error_message';

    const XML_PATH_ADMIN_CUSTOMER_GRID_NAME_NOBR = 'admin/customer/grid_name_nobr';
    const XML_PATH_ADMIN_PRODUCT_GRID_NAME_NOBR  = 'admin/product/grid_name_nobr';

    const XML_PATH_BASIC_COMANDA_CATCH_PENDING_ORDERS = 'basic/comanda/catch_pending_orders';

    const XML_PATH_BASIC_DRAFT_FONT_GROW = 'basic/draft/font_grow';
    const XML_PATH_BASIC_DRAFT_WORD_WRAP = 'basic/draft/word_wrap';

    const LOG = 'gamuza_basic.log';

    const LOG_DAYS = 30;
    const LOG_SIZE = 1024 * 1024;

    public function getLocaleCode ($scope = 'default', $scope_id = 0)
    {
        $read = Mage::getSingleton('core/resource')->getConnection('core_read');
        $table = Mage::getSingleton('core/resource')->getTableName('core_config_data');

        return $read->fetchOne(
            " SELECT value FROM $table " .
            " WHERE scope = '$scope' AND scope_id = $scope_id " .
            " AND path = 'general/locale/code'"
        );
    }

    public function getLogoUrl ()
    {
        $media = Mage::getBaseDir('media') . DS . 'store' . DS . 'info';
        $file  = Mage::getStoreConfig(self::XML_PATH_GENERAL_STORE_INFORMATION_LOGO);

        if (is_file($media . DS . $file))
        {
            return Mage::getBaseUrl('media') . 'store/info/' . $file;
        }
    }

    public function getTotals (Mage_Adminhtml_Block_Widget_Grid $grid)
    {
        $fieldsTotals = $grid->_fieldsTotals;

        foreach ($grid->getCollection () as $item)
        {
            foreach ($fieldsTotals as $id => $value)
            {
                $fieldsTotals [$id] += floatval ($item->getData ($id));
            }
        }

        $object = new Varien_Object ();
        $object->addData ($fieldsTotals);

        return $object;
    }

    public function getUserAgent ()
    {
        return $_SERVER ['HTTP_X_USER_AGENT']
            ?? Mage::helper ('core/http')->getHttpUserAgent (false);
    }

    public function hasAttributeSets ()
    {
        return Mage::getModel ('basic/config')
            ->getAttributeSets (Mage_Catalog_Model_Product::ENTITY)
            ->getSize ()
        ;
    }

    public function isComanda ()
    {
        return strpos ($_SERVER ['HTTP_USER_AGENT'], 'TolucaStoreComanda') !== false;
    }

    public function isMobile ()
    {
        /*
        $result = Zend_Http_UserAgent_Mobile::match(
            Mage::helper ('core/http')->getHttpUserAgent (),
            $_SERVER
        );

        return $result;
        */
        return preg_match ('/(iPad|iPhone|Darwin|Android|Dalvik)/i', $_SERVER ['HTTP_USER_AGENT']);
    }
}

