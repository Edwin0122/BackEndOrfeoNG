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

class CgEpsPqrs extends \yii\db\ActiveRecord
{
    public $nombreCgEpsPqrs;
    public $estadoCgEpsPqrs;
    public $creacionCgEpsPqrs;

    public static function tableName()
    {
        return 'cgEpsPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgEpsPqrs'], 'string'],
            [['estadoCgEpsPqrs'], 'integer'],
            [['creacionCgEpsPqrs'], 'safe'],
            [['nombreCgEpsPqrs','estadoCgEpsPqrs'], 'required'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'nombreCgEpsPqrs' => '',
            'estadoCgGeneroPqrs' => '',
            'estadoCgEpsPqrs' => '',
        ];
    }
}