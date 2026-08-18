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
 * This is the model class for table "cgMotivosDevolucion".
 *
 * @property int $idCgMotivoDevolucion Numero unico de la tabla
 * @property string $nombreCgMotivoDevolucion Nombre de los motivos de devolución
 * @property int $estadoCgMotivoDevolucion Estado de motivos de devolución 0 inactivo 10 activo
 * @property string $creacionCgMotivoDevolucion Creación del motivo de devolución
 */
class CgMotivosDevolucion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgMotivosDevolucion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgMotivoDevolucion'], 'required'],
            [['estadoCgMotivoDevolucion'], 'integer'],
            [['creacionCgMotivoDevolucion'], 'safe'],
            [['nombreCgMotivoDevolucion'], 'string', 'max' => 80],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgMotivoDevolucion' => 'Id motivo de devolución',
            'nombreCgMotivoDevolucion' => 'Nombre de los motivos de devolución',
            'estadoCgMotivoDevolucion' => 'Estado de motivos de devolución (0 inactivo 10 activo)',
            'creacionCgMotivoDevolucion' => 'Fecha de creación del motivo de devolución',
        ];
    }
}
