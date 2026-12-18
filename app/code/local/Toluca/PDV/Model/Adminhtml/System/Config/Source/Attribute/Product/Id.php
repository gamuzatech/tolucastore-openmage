<?php
/**
 * @package     Toluca_PDV
 * @copyright   Copyright (c) 2026 Gamuza Technologies (https://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

class Toluca_PDV_Model_Adminhtml_System_Config_Source_Attribute_Product_Id
    extends Toluca_PDV_Model_Adminhtml_System_Config_Source_Attribute_Product_Code
{
    public function getAttributeCollection ()
    {
        $collection = parent::getAttributeCollection ();

        $collection->addFieldToFilter ('is_global', Mage_Catalog_Model_Resource_Eav_Attribute::SCOPE_GLOBAL)
            ->addFieldToFilter ('attribute_code', array ('neq' => 'gtin'))
            ->addFieldToFilter ('attribute_code', array ('neq' => 'recurring_profile'))
            ->addFieldToFilter ('frontend_input', array ('eq'  => 'text'))
            ->addFieldToFilter ('frontend_label', array ('neq' => ''))
            ->addFieldToFilter ('frontend_label', array ('notnull' => true))
        ;

        return $collection;
    }

    public function toOptionArray ()
    {
        $result = parent::toOptionArray ();

        array_unshift ($result, array (
            'value' => 'entity_id',
            'label' => Mage::helper ('pdv')->__('ID ( entity_id )')
        ));

        return $result;
    }
}

