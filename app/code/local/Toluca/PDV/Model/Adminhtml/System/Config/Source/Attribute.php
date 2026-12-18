<?php
/**
 * @package     Toluca_PDV
 * @copyright   Copyright (c) 2026 Gamuza Technologies (https://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

class Toluca_PDV_Model_Adminhtml_System_Config_Source_Attribute
    extends Toluca_PDV_Model_Adminhtml_System_Config_Source_Abstract
{
    protected $_attributeField = 'attribute_id';

    public function getAttributeCollection ()
    {
        $collection = Mage::getResourceModel ('eav/entity_attribute_collection')
            ->setEntityTypeFilter ($this->getEntityTypeId ());
        $collection->getSelect ()->order ('frontend_label');

        return $collection;
    }

    public function toOptionArray ()
    {
        $result = null;

        $attributeCollection = $this->getAttributeCollection ();

        foreach ($attributeCollection as $attribute)
        {
            $result [] = array (
                'value' => $attribute->getData ($this->_attributeField),
                'label' => $attribute->getFrontendLabel () . ' ( ' . $attribute->getAttributeCode () . ' ) '
            );
        }

        return $result;
    }
}

