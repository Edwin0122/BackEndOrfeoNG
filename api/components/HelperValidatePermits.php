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
 * Clase validar si un usuario tiene permiso de acceso a una ruta específica
 */
class HelperValidatePermits
{
    public static function validateUserPermits($route, $userIdentity)
    {
        $operacion = str_replace("/", "%", $route);

        $validacion = false;
        foreach($userIdentity as $key => $rolOperacionVal)
        {
            if($rolOperacionVal->rolOperacion->nombreRolOperacion == $operacion)
            {
                $validacion = true;
                break;
            }
        }

        return $validacion;
    }
}
