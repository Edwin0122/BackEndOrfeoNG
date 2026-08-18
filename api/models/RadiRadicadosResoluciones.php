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
 * This is the model class for table "radiRadicadosResoluciones".
 *
 * @property int $idRadiRadicadoResoluciones
 * @property int $idRadiRadicado
 * @property int $numeroRadiRadicadoResolucion
 * @property string $fechaRadiRadicadoResolucion
 * @property float $valorRadiRadicadoResolucion
 * @property string $creacionRadiRadicadoResolucion
 *
 * @property RadiRadicados $idRadiRadicado0
 */
class RadiRadicadosResoluciones extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'radiRadicadosResoluciones';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idRadiRadicado', 'numeroRadiRadicadoResolucion', 'fechaRadiRadicadoResolucion'], 'required'],
            [['idRadiRadicado', 'numeroRadiRadicadoResolucion'], 'integer'],
            [['fechaRadiRadicadoResolucion', 'creacionRadiRadicadoResolucion'], 'safe'],
            [['valorRadiRadicadoResolucion'], 'number'],
            [['idRadiRadicado'], 'exist', 'skipOnError' => true, 'targetClass' => RadiRadicados::class, 'targetAttribute' => ['idRadiRadicado' => 'idRadiRadicado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idRadiRadicadoResoluciones' => 'Id Radi Radicado Resoluciones',
            'idRadiRadicado' => 'Id Radi Radicado',
            'numeroRadiRadicadoResolucion' => 'Numero Radi Radicado Resolucion',
            'fechaRadiRadicadoResolucion' => 'Fecha Radi Radicado Resolucion',
            'valorRadiRadicadoResolucion' => 'Valor Radi Radicado Resolucion',
            'creacionRadiRadicadoResolucion' => 'Creacion Radi Radicado Resolucion',
        ];
    }

    /**
     * Gets query for [[IdRadiRadicado0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdRadiRadicado0()
    {
        return $this->hasOne(RadiRadicados::class, ['idRadiRadicado' => 'idRadiRadicado']);
    }
}
