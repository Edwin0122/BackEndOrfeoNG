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
 * This is the model class for table "cgGrupoEtnicoPqrs".
 *
 * @property int $idCgGrupoEtnicoPqrs
 * @property string $nombreCgGrupoEtnicoPqrs
 * @property string $creacionCgGrupoEtnicoPqrs
 * @property int $estadoCgGrupoEtnicoPqrs
 * @property int $homologacionCgGrupoEtnicoPqrs		
 */
class CgGrupoEtnicoPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgGrupoEtnicoPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgGrupoEtnicoPqrs'], 'required'],
            [['creacionCgGrupoEtnicoPqrs'], 'safe'],
            [['estadoCgGrupoEtnicoPqrs','homologacionCgGrupoEtnicoPqrs'], 'integer'],
            [['nombreCgGrupoEtnicoPqrs'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgGrupoEtnicoPqrs' => '',
            'nombreCgGrupoEtnicoPqrs' => '',
            'creacionCgGrupoEtnicoPqrs' => '',
            'estadoCgGrupoEtnicoPqrs' => '',
        ];
    }
}
