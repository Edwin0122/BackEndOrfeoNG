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
 * This is the model class for table "cgTramites".
 *
 * @property int $idCgTramite
 * @property string $nombreCgTramite
 * @property int $estadoCgTramite
 * @property string $creacionCgTramite
 * @property int $tiempoRespuestaCgTramite
 * @property int $mostrarCgTramite
 *
 * @property RadiRadicados[] $radiRadicados
 */
class CgTramites extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgTramites';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgTramite'], 'required'],
            [['estadoCgTramite'], 'integer'],
            [['creacionCgTramite'], 'safe'],
            [['nombreCgTramite'], 'string', 'max' => 200],
            [['tiempoRespuestaCgTramite'], 'integer'],
            [['mostrarCgTramite'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgTramite' => 'Id trámite',
            'nombreCgTramite' => 'Nombre trámite',
            'estadoCgTramite' => 'Estado trámite',
            'creacionCgTramite' => 'Fecha creación trámite',
            'tiempoRespuestaCgTramite' => 'Tiempo de respuesta trámite',
            'mostrarCgTramite' => 'Mostrar el trámite',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRadiRadicados()
    {
        return $this->hasMany(RadiRadicados::class, ['idTramites' => 'idCgTramite']);
    }
}
