<?php
/**
 * @package     Gamuza_Basic
 * @copyright   Copyright (c) 2026 Gamuza Technologies (https://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

/**
 * PWA Controller
 */
class Gamuza_Basic_PwaController extends Mage_Core_Controller_Front_Action
{
    public function manifestAction ()
    {
        $name = Mage::getStoreConfig (Gamuza_Basic_Helper_Data::XML_PATH_GENERAL_STORE_INFORMATION_NAME);
        $description = Mage::getStoreConfig (Gamuza_Basic_Helper_Data::XML_PATH_GENERAL_STORE_INFORMATION_SHORT_DESCRIPTION);

        $locale = Mage::helper ('basic')->getLocaleCode ();
        $logo = Mage::helper ('basic')->getLogoUrl ();
        $url = Mage::helper ('core/url')->getHomeUrl ();

        $manifest = array (
            'name' => $name,
            'short_name' => $name,
            'description' => $description,
            'lang' => str_replace ('_', '-', $locale),
            'id' => $url,
            'start_url' => $url,
            'scope' => $url,
            'display' => 'standalone',
            'background_color' => '#54217c',
            'theme_color' => '#54217c',
            'icons' => array (
                array (
                    'src' => $logo,
                    'sizes' => '512x512',
                    'type' => 'image/png'
                ),
            ),
        );

        $this->getResponse()
            ->setHeader(
                'Content-Type',
                'application/manifest+json; charset=UTF-8',
                true
            )
            ->setHeader(
                'Cache-Control',
                'no-cache',
                true
            )
            ->setBody(
                Mage::helper ('core')->jsonEncode ($manifest)
            );
    }
}

