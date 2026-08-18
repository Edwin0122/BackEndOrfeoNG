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

namespace frontend\models;

use Yii;
use yii\base\Model;

/**
 * This is the model class for
 *
 * @property string $filterOperation
 */
class filterOperation extends Model
{ 

    public $idCgClasificacionPqrs, $idGdTrdTipoDocumental, $numeroRadiRadicado, $asuntoRadiRadicado;

    /**
     * {@inheritdoc}
     */
    public function rules() 
    {
        return [];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'numeroRadiRadicado' => '',
            'asuntoRadiRadicado' => '',
            'idCgClasificacionPqrs' => '',
            'idGdTrdTipoDocumental' => '',
        ];
    }
}
