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
 * @property int $idCgCausaRequerimientoPqrs
 * @property string $nombreCgCausaRequerimientoPqrs
 * @property string $creacionCgClasificacionPqrs
 * @property int $estadoCgCausaRequerimientoPqrs
 * @property int $idGdTrdTipoDocumental
 */
class CgCausaRequerimientoPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgCausaRequerimientoPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgCausaRequerimientoPqrs', 'idGdTrdTipoDocumental'], 'required'],
            [['creacioncgCgCausaRequerimientoPqrs'], 'safe'],
            [['estadoCgCausaRequerimientoPqrs'], 'integer'],
            [['nombreCgCausaRequerimientoPqrs'], 'string', 'max' => 80],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgCausaRequerimientoPqrs' => '',
            'idGdTrdTipoDocumental' => '',
            'nombreCgCausaRequerimientoPqrs' => '',
            'creacioncgCgCausaRequerimientoPqrs' => '',
            'estadoCgCausaRequerimientoPqrs' => '',
        ];
    }
}