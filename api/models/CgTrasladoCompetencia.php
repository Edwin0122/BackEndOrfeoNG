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
 * This is the model class for table "cgTrasladoCompetencia".
 *
 * @property int $idTrasladoCompetencia ID primario de la tabla traslado competencia
 * @property int $idRadiRadicado id radicado
 * @property int $idCgEntidadestrasladoRadicado id entidad traslado competencia
 * @property string $creacionTrasladoCompetencia Creación del registro
 *
 */
class CgTrasladoCompetencia extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgTrasladoCompetencia';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idRadiRadicado', 'idCgEntidadesTrasladoRadicado'], 'required'],
            [['idRadiRadicado', 'idCgEntidadesTrasladoRadicado'], 'integer'],
            [['creacionTrasladoCompetencia'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idTrasladoCompetencia' => 'Id TRaslado competencia',
            'idRadiRadicado' => 'Id del radicado',
            'idCgEntidadestrasladoRadicado' => 'id entidad traslado competencia',
            'creacionTrasladoCompetencia' => 'Creacion traslado competencia',
        ];
    }

     /**
     * Gets query for [[Clientes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRadicado()
    {
        return $this->hasOne(RadiRadicados::class, ['idRadiRadicado' => 'idRadiRadicado']);
    }

}
