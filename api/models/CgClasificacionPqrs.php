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
 * This is the model class for table "cgClasificacionPqrs".
 *
 * @property int $idCgClasificacionPqrs
 * @property string $nombreCgClasificacionPqrs
 * @property string $creacionCgClasificacionPqrs
 * @property int $estadoCgClasificacionPqrs
 * @property int $idCgCausaRequerimientoPqrs
 */
class CgClasificacionPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgClasificacionPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgClasificacionPqrs', 'idCgCausaRequerimientoPqrs'], 'required'],
            [['creacionCgClasificacionPqrs'], 'safe'],
            [['estadoCgClasificacionPqrs'], 'integer'],
            [['nombreCgClasificacionPqrs'], 'string', 'max' => 80],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgClasificacionPqrs' => '',
            'idCgCausaRequerimientoPqrs' => '',
            'nombreCgClasificacionPqrs' => '',
            'creacionCgClasificacionPqrs' => '',
            'estadoCgClasificacionPqrs' => '',
        ];
    }
}
