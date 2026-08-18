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
 * This is the model class for table "radiPrioridades".
 *
 * @property int $idRadiPrioridad
 * @property string $nombreRadiPrioridad
 * @property int $estadoRadiPrioridad
 * @property string $creacionRadiPrioridad
 *
 * @property RadiRadicados[] $radiRadicados
 */
class RadiPrioridades extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'radiPrioridades';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreRadiPrioridad'], 'required'],
            [['estadoRadiPrioridad'], 'integer'],
            [['creacionRadiPrioridad'], 'safe'],
            [['nombreRadiPrioridad'], 'string', 'max' => 45],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idRadiPrioridad' => 'Id Radi Prioridad',
            'nombreRadiPrioridad' => 'Nombre Radi Prioridad',
            'estadoRadiPrioridad' => 'Estado Radi Prioridad',
            'creacionRadiPrioridad' => 'Creacion Radi Prioridad',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRadiRadicados()
    {
        return $this->hasMany(RadiRadicados::class, ['idPrioridadRadiRadicados' => 'idRadiPrioridad']);
    }
}
