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
 * This is the model class for table "CgRangoEdadPqrs".
 *
 * @property int $idCgRangoEdadPqrs
 * @property string $nombreCgRangoEdadPqrs
 * @property string $estadoCgRangoEdadPqrs
 * @property int $creacionCgRangoEdadPqrs
 */
class CgRangoEdadPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgRangoEdadPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgRangoEdadPqrs'], 'required'],
            [['creacionCgRangoEdadPqrs'], 'safe'],
            [['estadoCgRangoEdadPqrs'], 'integer'],
            [['nombreCgRangoEdadPqrs'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgRangoEdadPqrs' => '',
            'nombreCgRangoEdadPqrs' => '',
            'creacionCgRangoEdadPqrs' => '',
            'estadoCgRangoEdadPqrs' => '',
        ];
    }
}
