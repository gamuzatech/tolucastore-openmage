<?php
/**
 * @package     Toluca_PDV
 * @copyright   Copyright (c) 2025 Gamuza Technologies (https://www.gamuza.com.br/)
 * @author      Eneias Ramos de Melo <eneias@gamuza.com.br>
 */

/**
 * Balance API
 */
class Toluca_PDV_Model_Balance_Api extends Mage_Api_Model_Resource_Abstract
{
    public const PATTERN = '/\x02\s*(\d+(?:\.\d+)?)[\r\x03]/';

    public function weight ()
    {
        $result = -1;

        $config = Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_PDV_BALANCE_TYPE);

        switch ($config)
        {
            case 'serial':
            {
                $device = Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_PDV_BALANCE_DEVICE);

                $fp = fopen ($device, 'r');

                if (!$fp)
                {
                    $error_message = Mage::helper ('pdv')->__('Cannot open device %s', $device);
                    $error_code = -1;

                    $this->_fault ('data_invalid', sprintf ('%s [ %s ]', $error_message, $error_code));
                }

                stream_set_blocking ($fp, false);

                while (($buffer = fgets ($fp)) !== false)
                {
                    $result = $buffer;
                }

                fclose ($fp);

                break;
            }
            case 'tcp':
            {
                $ip       = Mage::getStoreConfig (Toluca_PDV_Helper_Data::XML_PATH_PDV_BALANCE_IP);
                $port     = Mage::getStoreConfigAsInt (Toluca_PDV_Helper_Data::XML_PATH_PDV_BALANCE_PORT);
                $attempts = Mage::getStoreConfigAsInt (Toluca_PDV_Helper_Data::XML_PATH_PDV_BALANCE_ATTEMPTS);
                $timeout  = Mage::getStoreConfigAsInt (Toluca_PDV_Helper_Data::XML_PATH_PDV_BALANCE_TIMEOUT);

                /*
                $fp = fsockopen ($ip, $port, $error_code, $error_message, floatval ($attempts));
                */

                $fp = stream_socket_client ("tcp://{$ip}:{$port}", $error_code, $error_message, floatval ($attempts));

                if (!$fp)
                {
                    $error_message = Mage::helper ('pdv')->__($error_message);

                    $this->_fault ('data_invalid', sprintf ('%s [ %s ]', $error_message, $error_code));
                }

                stream_set_timeout ($fp, intval ($timeout));

                /*
                while (($buffer = fgets ($fp)) !== false)
                {
                    $result = $buffer;
                }
                */

                $buffer = "";

                while (strpbrk ($buffer, "\r\x03") === false)
                {
                    $chunk = fread ($fp, 16);

                    if (!empty ($chunk))
                    {
                        $buffer .= $chunk;
                    }

                    $meta = stream_get_meta_data ($fp);

                    if ($meta ['timed_out'] || feof ($fp))
                    {
                        break;
                    }
                }

                fclose ($fp);

                if (preg_match (self::PATTERN, $buffer, $matches))
                {
                    $result = strpos ($matches [1], '.') !== false
                        ? floatval ($matches [1]) * 1000
                        : floatval ($matches [1]);
                }

                break;
            }
        }

        return $result;
    }
}
