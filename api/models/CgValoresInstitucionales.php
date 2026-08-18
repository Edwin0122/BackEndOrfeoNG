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
 * This is the model class for table "cgValoresInstitucionales".
 *
 * @property int $idCgValoresInstitucionales
 * @property string $idCgClasificacionPqrs
 * @property string $nombreCgValoresInstitucionales
 * @property int $estadoCgValoresInstitucionales
 * @property int $creacionCgValoresInstitucionales
 */
class CgValoresInstitucionales extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgValoresInstitucionales';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgValoresInstitucionales', 'idCgClasificacionPqrs'], 'required'],
            [['creacionCgValoresInstitucionales'], 'safe'],
            [['estadoCgValoresInstitucionales'], 'integer'],
            [['nombreCgValoresInstitucionales'], 'string', 'max' => 80],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgValoresInstitucionales' => '',
            'idCgClasificacionPqrs' => '',
            'nombreCgValoresInstitucionales' => '',
            'estadoCgValoresInstitucionales' => '',
            'creacionCgValoresInstitucionales' => '',
        ];
    }
}