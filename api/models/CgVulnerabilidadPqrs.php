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
 * This is the model class for table "cgVulnerabilidadPqrs".
 *
 * @property int $idCgVulnerabilidadPqrs
 * @property string $nombreCgVulnerabilidadPqrs
 * @property string $estadoCgVulnerabilidadPqrs
 * @property int $creacionCgVulnerabilidadPqrs
 */
class CgVulnerabilidadPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgVulnerabilidadPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgVulnerabilidadPqrs'], 'required'],
            [['creacionCgVulnerabilidadPqrs'], 'safe'],
            [['estadoCgVulnerabilidadPqrs'], 'integer'],
            [['nombreCgVulnerabilidadPqrs'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgVulnerabilidadPqrs' => '',
            'nombreCgVulnerabilidadPqrs' => '',
            'creacionCgVulnerabilidadPqrs' => '',
            'estadoCgVulnerabilidadPqrs' => '',
        ];
    }
}
