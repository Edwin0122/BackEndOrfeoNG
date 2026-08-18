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
 * This is the model class for table "cgTipoDiscapacidadPqrs".
 *
 * @property int $idcgTipoDiscapacidadPqrs
 * @property string $nombrecgTipoDiscapacidadPqrs
 * @property string $creacioncgTipoDiscapacidadPqrs
 * @property int $estadocgTipoDiscapacidadPqrs	
 */
class CgTipoDiscapacidadPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgTipoDiscapacidadPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombrecgTipoDiscapacidadPqrs'], 'required'],
            [['creacioncgTipoDiscapacidadPqrs'], 'safe'],
            [['estadocgTipoDiscapacidadPqrs'], 'integer'],
            [['nombrecgTipoDiscapacidadPqrs'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idcgTipoDiscapacidadPqrs' => '',
            'nombrecgTipoDiscapacidadPqrs' => '',
            'creacioncgTipoDiscapacidadPqrs' => '',
            'estadocgTipoDiscapacidadPqrs' => '',
        ];
    }
}