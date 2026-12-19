<?php
/**
 * @package     Gamuza_Basic
 * @copyright   Copyright (c) 2026 Gamuza Technologies (https://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

/**
 * Free shipping model
 */
class Gamuza_Basic_Model_Shipping_Carrier_Freeshipping extends Mage_Shipping_Model_Carrier_Freeshipping
{
    /**
     * Allows free shipping when all product items have free shipping (promotions etc.)
     *
     * @param Mage_Shipping_Model_Rate_Request $request
     */
    protected function _updateFreeMethodQuote ($request)
    {
        $freeShipping = false;
        $items = $request->getAllItems ();
        $c = count ($items);

        for ($i = 0; $i < $c; $i ++)
        {
            if ($items [$i]->getQuote () instanceof Mage_Sales_Model_Quote)
            {
                if ($items [$i]->getQuote ()->getData (Gamuza_Basic_Helper_Data::ORDER_ATTRIBUTE_IS_APP)
                    && Mage::getStoreConfigFlag (Gamuza_Basic_Helper_Data::XML_PATH_GENERAL_STORE_INFORMATION_FREE_SHIPPING))
                {
                    $freeShipping = true;
                }
                else
                {
                    return parent::_updateFreeMethodQuote ($request);
                }
            }
        }

        if ($freeShipping)
        {
            $request->setFreeShipping (true);
        }
    }
}

