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

namespace api\models;

use Yii;

/**
 * This is the model class for table "CgClasificacionxTrdTipoPqrs".
 *
 * @property int $idCgClasificacionxTrdTipoPqrs 
 * @property int $idGdTrdTipoDocumental
 * @property int $idCgClasificacionPqrs
 * @property int idCgCausaRequerimientoPqrs
 */
class CgClasificacionxTrdTipoPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'CgClasificacionxTrdTipoPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idCgClasificacionPqrs','idGdTrdTipoDocumental','idCgCausaRequerimientoPqrs'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgClasificacionPqrs' => '',
            'idGdTrdTipoDocumental' => '',
            'idCgCausaRequerimientoPqrs' => '',
        ];
    }
}
