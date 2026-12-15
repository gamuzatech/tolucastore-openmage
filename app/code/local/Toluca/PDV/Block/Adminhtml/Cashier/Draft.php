<?php
/**
 * @package     Toluca_PDV
 * @copyright   Copyright (c) 2023 Gamuza Technologies (https://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

class Toluca_PDV_Block_Adminhtml_Cashier_Draft extends Mage_Adminhtml_Block_Template
{
    private $_wordwrap = 48; // default

    public function __construct ()
    {
        parent::__construct ();

        $this->_wordwrap = intval (Mage::getStoreConfig ('basic/draft/word_wrap'));
    }

    public function getLineSeparator ($title = null)
    {
        $result = str_repeat ('-', $this->_wordwrap);

        if (empty ($title))
        {
            return $result;
        }

        $title = sprintf (' %s ', $title);

        $position = strlen ($result) / 2 - strlen ($title) / 2;

        for ($i = 0; $i < strlen ($title); $i ++)
        {
            $result [$i + $position] = $title [$i];
        }

        return $result;
    }

    public function getOrderPayments ($cashier, $operator, $history, $multi = false)
    {
        $collection = $this->_getOrderCollection ($cashier, $operator, $history);

        if ($multi && Mage::helper ('core')->isModuleEnabled ('Gamuza_Basic'))
        {
            $collection->getSelect ()
                ->reset (Zend_Db_Select::COLUMNS)
                ->columns (array (
                    'entity_id' => 'bfop.entity_id',
                ))
                ->join(
                    array ('bfop' => Mage::getSingleton ('core/resource')->getTablename ('basic/order_payment')),
                    'main_table.entity_id = bfop.order_id',
                    array(
                        'payment_method' => 'bfop.method',
                        'payment_count'  => 'COUNT(bfop.entity_id)',
                        'payment_amount' => 'SUM(bfop.amount)',
                    )
                )
                ->group ('bfop.method')
                ->order ('payment_count DESC')
                ->order ('payment_amount DESC')
                ->where ('is_multi_payment = 1')
            ;

            return $collection;
        }

        $collection->getSelect ()
            ->join(
                array ('sfop' => Mage::getSingleton ('core/resource')->getTablename ('sales/order_payment')),
                'main_table.entity_id = sfop.parent_id',
                array(
                    'payment_method' => 'sfop.method',
                    'payment_count'  => 'COUNT(sfop.entity_id)',
                    'payment_amount' => 'SUM(sfop.base_amount_paid)',
                )
            )
            ->group ('sfop.method')
            ->order ('payment_count DESC')
            ->order ('payment_amount DESC')
            ->where ('is_multi_payment IS NULL OR is_multi_payment = 0')
        ;

        return $collection;
    }

    public function getOrderShipments ($cashier, $operator, $history)
    {
        $collection = $this->_getOrderCollection ($cashier, $operator, $history);

        $collection->getSelect ()
            ->columns (array(
                'shipment_count'  => 'COUNT(entity_id)',
                'shipment_amount' => 'SUM(base_shipping_amount)',
            ))
            ->group ('shipping_method')
            ->order ('shipment_count DESC')
            ->order ('shipment_amount DESC')
        ;

        return $collection;
    }

    public function getOrderProducts ($cashier, $operator, $history)
    {
        $resource = Mage::getSingleton ('core/resource');
        $read = $resource->getConnection ('core_read');

        $select = $read->select ()
            ->from (
                array ('ccp1' => $resource->getTableName ('catalog/category_product')),
                array (
                    'category_id' => new Zend_Db_Expr ('MIN(category_id)'),
                    'product_id',
                )
            )
            ->group ('product_id')
        ;

        $collection = $this->_getOrderCollection ($cashier, $operator, $history);

        $collection = Mage::getModel ('sales/order_item')->getCollection ()
            ->addFieldToFilter ('order_id', array ('in' => $collection->getAllIds ()))
            ->addFieldToFilter ('parent_item_id', array ('null' => true))
        ;

        $collection->getSelect ()
            ->joinLeft (
                array ('ccp2' => $select),
                'ccp2.product_id = main_table.product_id',
                array (
                    'category_id',
                )
            )
            ->columns (array(
                'product_count'  => 'SUM(qty_invoiced)',
                'product_amount' => 'SUM(base_row_invoiced)',
            ))
            ->group ('ccp2.category_id')
            ->group ('main_table.product_id')
            ->order ('ccp2.category_id ASC')
            ->order ('main_table.name ASC')
            ->order ('product_count DESC')
            ->order ('product_amount DESC')
        ;

        return $collection;
    }

    public function getOrderCategories ($cashier, $operator, $history)
    {
        $nameAttribute = Mage::getModel ('eav/entity_attribute')->loadByCode (Mage_Catalog_Model_Category::ENTITY, 'name');
        $activeAttribute = Mage::getModel ('eav/entity_attribute')->loadByCode (Mage_Catalog_Model_Category::ENTITY, 'is_active');

        $collection = $this->getOrderProducts ($cashier, $operator, $history);

        $collection->getSelect ()
            ->join(
                array ('ccp' => Mage::getSingleton ('core/resource')->getTablename ('catalog/category_product')),
                'main_table.product_id = ccp.product_id',
                array(
                    'category_id' => 'ccp.category_id',
                )
            )
            ->join(
                array ('ccev' => Mage::getSingleton ('core/resource')->getTableName ('catalog_category_entity_' . $nameAttribute->getBackendType ())),
                sprintf ('ccp.category_id = ccev.entity_id and ccev.store_id = 0 and ccev.attribute_id = %s', $nameAttribute->getAttributeId ()),
                array(
                    'category_name' => 'ccev.value',
                )
            )
            ->join(
                array ('ccei' => Mage::getSingleton ('core/resource')->getTableName ('catalog_category_entity_' . $activeAttribute->getBackendType ())),
                sprintf ('ccp.category_id = ccei.entity_id and ccei.store_id = 0 and ccei.value = 1 and ccei.attribute_id = %s', $activeAttribute->getAttributeId ()),
                array(
                    'category_active' => 'ccei.value',
                )
            )
            ->reset (Zend_Db_Select::GROUP)
            ->group ('ccp.category_id')
        ;

        return $collection;
    }

    public function _getOrderCollection ($cashier, $operator, $history)
    {
        $collection = Mage::getModel ('sales/order')->getCollection ()
            ->addFieldToFilter ('is_pdv', array ('eq' => true))
            ->addFieldToFilter ('pdv_cashier_id', array ('eq' => $cashier->getId ()))
            ->addFieldToFilter ('pdv_operator_id', array ('eq' => $operator->getId ()))
            ->addFieldToFilter ('pdv_history_id', array ('eq' => $history->getId ()))
        ;

        if (!Mage::getStoreConfigFlag ('pdv/cashier/show_pending_orders'))
        {
             $collection->addFieldToFilter ('state', array ('in' => array (
                 Mage_Sales_Model_Order::STATE_PROCESSING,
                 Mage_Sales_Model_Order::STATE_COMPLETE,
             )));
        }

        return $collection;
    }
}

