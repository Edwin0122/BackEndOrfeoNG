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
 * This is the model class for table "gdhistoricoexpedientes".
 *
 * @property int $idGdHistoricoExpediente
 * @property int $idGdExpediente
 * @property int $idUser
 * @property int $idGdTrdDependencia
 * @property int $operacionGdHistoricoExpediente
 * @property string $observacionGdHistoricoExpediente
 * @property int $estadoGdHistoricoExpediente
 * @property string $creacionGdHistoricoExpediente
 *
 * @property GdexpedientesInclusion $idGdExpediente
 * @property User $idUser
 * @property GdTrdDependencias $idGdTrdDependencia
 */
class GdHistoricoExpedientes extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'gdHistoricoExpedientes';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idGdExpediente', 'idUser', 'idGdTrdDependencia', 'operacionGdHistoricoExpediente', 'observacionGdHistoricoExpediente'], 'required'],
            [['idGdExpediente', 'idUser', 'idGdTrdDependencia', 'operacionGdHistoricoExpediente', 'estadoGdHistoricoExpediente'], 'integer'],
            [['observacionGdHistoricoExpediente'], 'string'],
            [['creacionGdHistoricoExpediente'], 'safe'],
            [['idGdExpediente'], 'exist', 'skipOnError' => true, 'targetClass' => GdExpedientes::class, 'targetAttribute' => ['idGdExpediente' => 'idGdExpediente']],
            [['idUser'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['idUser' => 'id']], 
            [['idGdTrdDependencia'], 'exist', 'skipOnError' => true, 'targetClass' => GdTrdDependencias::class, 'targetAttribute' => ['idGdTrdDependencia' => 'idGdTrdDependencia']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idGdHistoricoExpediente' => 'Id Gd Historico Expediente',
            'idGdExpediente' => 'Id Gd Expediente',
            'idUser' => 'Id User',
            'idGdTrdDependencia' => 'Id Gd Trd Dependencia',
            'operacionGdHistoricoExpediente' => 'Operacion Gd Historico Expediente',
            'observacionGdHistoricoExpediente' => 'Observacion Gd Historico Expediente',
            'estadoGdHistoricoExpediente' => 'Estado Gd Historico Expediente',
            'creacionGdHistoricoExpediente' => 'Creacion Gd Historico Expediente',
        ];
    }

    /**
     * Gets query for [[gdExpedienteInclusion]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGdExpediente()
    {
        return $this->hasOne(GdExpedientes::class, ['idGdExpediente' => 'idGdExpediente']);
    }

    /**
     * Gets query for [[userHistoricoExpediente]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUserHistoricoExpediente()
    {
        return $this->hasOne(User::class, ['id' => 'idUser']);
    }

    /**
     * Gets query for [[gdTrdDependencia0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGdTrdDependencia()
    {
        return $this->hasOne(GdtrdDependencias::class, ['idGdTrdDependencia' => 'idGdTrdDependencia']);
    }

}
