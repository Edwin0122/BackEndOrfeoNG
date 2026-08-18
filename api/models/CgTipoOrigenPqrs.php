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
 * @property int $idcgTipoOrigenPqrs
 * @property string $nombreCgGrupoEtnicoPqrs
 * @property string $creacioncgTipoOrigenPqrs
 * @property int $estadocgTipoOrigenPqrs	
 */
class CgTipoOrigenPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgTipoOrigenPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombrecgTipoOrigenPqrs'], 'required'],
            [['creacioncgTipoOrigenPqrs'], 'safe'],
            [['estadocgTipoOrigenPqrs'], 'integer'],
            [['nombrecgTipoOrigenPqrs'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idcgTipoOrigenPqrs' => '',
            'nombrecgTipoOrigenPqrs' => '',
            'creacioncgTipoOrigenPqrs' => '',
            'estadocgTipoOrigenPqrs' => '',
        ];
    }
}