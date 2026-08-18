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
 * This is the model class for table "cgGeneroPqrs".
 *
 * @property int $idCgGeneroPqrs
 * @property string $nombreCgClasificacionPqrs
 * @property string $creacionCgClasificacionPqrs
 * @property int $estadoCgClasificacionPqrs
 */
class CgGeneroPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgGeneroPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgGeneroPqrs'], 'required'],
            [['creacionCgGeneroPqrs'], 'safe'],
            [['estadoCgGeneroPqrs'], 'integer'],
            [['nombreCgGeneroPqrs'], 'string', 'max' => 80],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgGeneroPqrs' => '',
            'nombreCgGeneroPqrs' => '',
            'creacionCgGeneroPqrs' => '',
            'estadoCgGeneroPqrs' => '',
        ];
    }
}
