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
 * This is the model class for table "clienteEncuestas".
 *
 * @property int $idClienteEncuesta
 * @property int $idCgEncuesta Identificador único de la encuesta
 * @property string $tokenClienteEncuesta
 * @property string|null $fechaClienteEncuesta Fecha en que el ciudadano realizo la encuesta
 * @property int $estadoClienteEncuesta
 * @property string $creacionClienteEncuesta
 * @property string $email email del cliente
 *
 * @property CgEncuestas $idCgEncuesta0
 * @property EncuestaCalificaciones[] $encuestaCalificaciones
 */
class ClienteEncuestas extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'clienteEncuestas';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idClienteEncuesta', 'idCgEncuesta', 'estadoClienteEncuesta'], 'integer'],
            [['idCgEncuesta', 'tokenClienteEncuesta', 'email'], 'required'],
            [['tokenClienteEncuesta', 'email'], 'string', 'max' => 255],
            [['fechaClienteEncuesta', 'creacionClienteEncuesta'], 'safe'],
            [['idClienteEncuesta'], 'unique'],
            [['idCgEncuesta'], 'exist', 'skipOnError' => true, 'targetClass' => CgEncuestas::class, 'targetAttribute' => ['idCgEncuesta' => 'idCgEncuesta']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idClienteEncuesta' => 'Id Cliente Encuesta',
            'idCgEncuesta' => 'Id Cg Encuesta',
            'tokenClienteEncuesta' => 'Token Cliente Encuesta',
            'fechaClienteEncuesta' => 'Fecha Cliente Encuesta',
            'estadoClienteEncuesta' => 'Estado Cliente Encuesta',
            'creacionClienteEncuesta' => 'Creacion Cliente Encuesta',
            'email' => 'Email',
        ];
    }

    /**
     * Gets query for [[IdCgEncuesta0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdCgEncuesta0()
    {
        return $this->hasOne(CgEncuestas::class, ['idCgEncuesta' => 'idCgEncuesta']);
    }

    /**
     * Gets query for [[EncuestaCalificaciones]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEncuestaCalificaciones()
    {
        return $this->hasMany(EncuestaCalificaciones::class, ['idClienteEncuesta' => 'idClienteEncuesta']);
    }
}
