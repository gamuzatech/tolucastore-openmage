<?php
/**
 * @package     Toluca_PDV
 * @copyright   Copyright (c) 2026 Gamuza Technologies (https://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

abstract class Toluca_PDV_Model_Adminhtml_System_Config_Source_Abstract
{
    protected $_entityType = '';

    public function getEntityTypeId ()
    {
        $result = Mage::getSingleton ('eav/config')
            ->getEntityType ($this->_entityType)
            ->getId ();

        return $result;
    }
}

