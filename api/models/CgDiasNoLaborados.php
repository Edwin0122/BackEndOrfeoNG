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
 * This is the model class for table "cgdiasnolaborados".
 *
 * @property int $idCgDiaNoLaborado Identificador único del día no laborado
 * @property string $fechaCgDiaNoLaborado Fecha del día no laborado
 * @property int $estadoCgDiaNoLaborado Estado del  del día no laborado 10 activo 0 Inactivo
 * @property string $creacionCgDiaNoLaborado Fecha de creación del expediente
 */
class CgDiasNoLaborados extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgDiasNoLaborados';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['fechaCgDiaNoLaborado'], 'required'],
            [['fechaCgDiaNoLaborado', 'creacionCgDiaNoLaborado'], 'safe'],
            [['estadoCgDiaNoLaborado'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgDiaNoLaborado' => 'Id día no laborado',
            'fechaCgDiaNoLaborado' => 'Fecha día no laborado',
            'estadoCgDiaNoLaborado' => 'Estado día no laborado',
            'creacionCgDiaNoLaborado' => 'Creacion día no laborado',
        ];
    }
}
