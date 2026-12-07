<?php
/**
 * @package     Toluca_PDV
 * @copyright   Copyright (c) 2026 Gamuza Technologies (https://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

/**
 * Used in creating options for Balance_Type config value selection
 */
class Toluca_PDV_Model_Adminhtml_System_Config_Source_Balance_Type
{
    /**
     * Options getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        $result = array(
            array ('value' => Toluca_PDV_Helper_Data::BALANCE_TYPE_NONE,   'label' => Mage::helper ('pdv')->__('None')),
            /*
            array ('value' => Toluca_PDV_Helper_Data::BALANCE_TYPE_FILE,   'label' => Mage::helper ('pdv')->__('File')),
            array ('value' => Toluca_PDV_Helper_Data::BALANCE_TYPE_RAW,    'label' => Mage::helper ('pdv')->__('Raw')),
            */
            array ('value' => Toluca_PDV_Helper_Data::BALANCE_TYPE_SERIAL, 'label' => Mage::helper ('pdv')->__('Serial')),
            array ('value' => Toluca_PDV_Helper_Data::BALANCE_TYPE_TCP,    'label' => Mage::helper ('pdv')->__('TCP')),
        );

        return $result;
    }

    /**
     * Get options in "key-value" format
     *
     * @return array
     */
    public function toArray()
    {
        $result = array(
            Toluca_PDV_Helper_Data::BALANCE_TYPE_NONE   => Mage::helper ('pdv')->__('None'),
            /*
            Toluca_PDV_Helper_Data::BALANCE_TYPE_FILE   => Mage::helper ('pdv')->__('File'),
            Toluca_PDV_Helper_Data::BALANCE_TYPE_RAW    => Mage::helper ('pdv')->__('Raw'),
            */
            Toluca_PDV_Helper_Data::BALANCE_TYPE_SERIAL => Mage::helper ('pdv')->__('Serial'),
            Toluca_PDV_Helper_Data::BALANCE_TYPE_TCP    => Mage::helper ('pdv')->__('TCP'),
        );

        return $result;
    }
}

