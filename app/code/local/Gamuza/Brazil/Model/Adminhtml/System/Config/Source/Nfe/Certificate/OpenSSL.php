<?php
/**
 * @package     Gamuza_Brazil
 * @copyright   Copyright (c) 2026 Gamuza Technologies (https://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

/**
 * Used in creating options for Nfe_Certificate_OpenSSL config value selection
 */
class Gamuza_Brazil_Model_Adminhtml_System_Config_Source_Nfe_Certificate_OpenSSL
{
    /**
     * Options getter
     *
     * @return array
     */
    public function toOptionArray()
    {
        $result = array(
            array ('value' => Gamuza_Brazil_Helper_Data::NFE_CERTIFICATE_A3_OPENSSL_ENGINE,   'label' => Mage::helper ('brazil')->__('Engine')),
            array ('value' => Gamuza_Brazil_Helper_Data::NFE_CERTIFICATE_A3_OPENSSL_PROVIDER, 'label' => Mage::helper ('brazil')->__('Provider')),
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
            Gamuza_Brazil_Helper_Data::NFE_CERTIFICATE_A3_OPENSSL_ENGINE   => Mage::helper ('brazil')->__('Engine'),
            Gamuza_Brazil_Helper_Data::NFE_CERTIFICATE_A3_OPENSSL_PROVIDER => Mage::helper ('brazil')->__('Provider'),
        );

        return $result;
    }
}

