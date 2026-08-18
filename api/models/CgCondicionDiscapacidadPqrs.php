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
 * This is the model class for table "cgCondicionDiscapacidadPqrs".
 *
 * @property int $idCgCondicionDiscapacidadPqrs
 * @property string $nombreCgCondicionDiscapacidadPqrs
 * @property string $creacionCgCondicionDiscapacidadPqrs
 * @property int $estadoCgCondicionDiscapacidadPqrs
 */
class CgCondicionDiscapacidadPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgCondicionDiscapacidadPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgCondicionDiscapacidadPqrs'], 'required'],
            [['creacionCgCondicionDiscapacidadPqrs'], 'safe'],
            [['estadoCgCondicionDiscapacidadPqrs'], 'integer'],
            [['nombreCgCondicionDiscapacidadPqrs'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgCondicionDiscapacidadPqrs' => '',
            'nombreCgCondicionDiscapacidadPqrs' => '',
            'creacionCgCondicionDiscapacidadPqrs' => '',
            'estadoCgCondicionDiscapacidadPqrs' => '',
        ];
    }
}
