<?php
/**
 * Que es este módulo o Archivo
 *
 * Descripcion Larga
 *
 * @category     Gestion Documental
 * @package      Orfeo Cisc Sas 
 * @subpackage   XXXX 
 * @author       CISC SAS (https://ciscsas.com/)
 * @since        Archivo disponible desde la version 1.0.0
 */
namespace api\components;

/**
 * Clase para encriptar parametros
 */
class HelperEncrypt{
    public static function encrypt($string){
        $output = false;
        $encrypt_method = "AES-256-CBC";
        $secret_key = 'llaveEncriptacion';
        $secret_iv = 'vectorInicializacion';
        $key = hash('sha256', $secret_key);
        $iv = substr(hash('sha256', $secret_iv), 0, 16);

        $output = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
        $output = base64_encode($output);
        return $output;
    }

    public static function decrypt($string){
        $output = false;
        $encrypt_method = "AES-256-CBC";
        $secret_key = 'llaveEncriptacion';
        $secret_iv = 'vectorInicializacion';
        $key = hash('sha256', $secret_key);
        $iv = substr(hash('sha256', $secret_iv), 0, 16);

        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
        return $output;
    }
}
