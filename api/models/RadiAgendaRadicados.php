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
 * This is the model class for table "radiAgendaRadicados".
 *
 * @property int $idRadiAgendaRadicados
 * @property int $idRadiRadicado id radicado
 * @property string $fechaProgramadaRadiAgenda fecha programada para el evento del radicado
 * @property string $descripcionRadiAgenda descripcion del evento programado
 * @property int $estadoRadiAgenda 0 // inactiva - 10 // Activa
 *
 * @property RadiRadicados $radiRadicado
 */
class RadiAgendaRadicados extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'radiAgendaRadicados';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idRadiRadicado', 'fechaProgramadaRadiAgenda', 'descripcionRadiAgenda', 'estadoRadiAgenda'], 'required'],
            [['idRadiRadicado', 'estadoRadiAgenda'], 'integer'],
            [['fechaProgramadaRadiAgenda'], 'safe'],
            [['descripcionRadiAgenda'], 'string', 'max' => 500],
            [['idRadiRadicado'], 'exist', 'skipOnError' => true, 'targetClass' => RadiRadicados::class, 'targetAttribute' => ['idRadiRadicado' => 'idRadiRadicado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idRadiAgendaRadicados' => 'Id Radi Agenda Radicados',
            'idRadiRadicado' => 'Id Radi Radicado',
            'fechaProgramadaRadiAgenda' => 'Fecha Programada Radi Agenda',
            'descripcionRadiAgenda' => 'Descripcion Radi Agenda',
            'estadoRadiAgenda' => 'Estado Radi Agenda',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRadiRadicado()
    {
        return $this->hasOne(RadiRadicados::class, ['idRadiRadicado' => 'idRadiRadicado']);
    }
}
