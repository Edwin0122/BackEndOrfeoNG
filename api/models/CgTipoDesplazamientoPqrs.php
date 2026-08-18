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
 * @property int $idcgTipoDesplazamientoPqrs
 * @property string $nombrecgTipoDesplazamientoPqrs
 * @property string $creacioncgTipoDesplazamientoPqrs
 * @property int $estadocgTipoDesplazamientoPqrs
 */

class CgTipoDesplazamientoPqrs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgTipoDesplazamientoPqrs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombrecgTipoDesplazamientoPqrs'], 'required'],
            [['creacioncgTipoDesplazamientoPqrs'], 'safe'],
            [['estadocgTipoDesplazamientoPqrs'], 'integer'],
            [['nombrecgTipoDesplazamientoPqrs'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idcgTipoDesplazamientoPqrs' => '',
            'nombrecgTipoDesplazamientoPqrs' => '',
            'creacioncgTipoDesplazamientoPqrs' => '',
            'estadocgTipoDesplazamientoPqrs' => '',
        ];
    }
}