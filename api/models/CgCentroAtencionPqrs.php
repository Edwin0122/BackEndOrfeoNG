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
 * This is the model class for table "CgCentroAtencionPqrs".
 *
 * @property int $idCgCentroAtencionPqrs
 * @property string $nombreCgCentroAtencionPqrs
 * @property string $creacionCgCentroAtencionPqrs
 * @property int $estadoCgCentroAtencionPqrs
 */
class CgCentroAtencionPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgCentroAtencionPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgCentroAtencionPqrs'], 'required'],
            [['creacionCgCentroAtencionPqrs'], 'safe'],
            [['estadoCgCentroAtencionPqrs'], 'integer'],
            [['nombreCgCentroAtencionPqrs'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgCentroAtencionPqrs' => '',
            'nombreCgCentroAtencionPqrs' => '',
            'creacionCgCentroAtencionPqrs' => '',
            'estadoCgCentroAtencionPqrs' => '',
        ];
    }
}
