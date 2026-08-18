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
 * This is the model class for table "tiposArchivos".
 *
 * @property int $idTipoArchivo Campo primario de la tabla
 * @property string $tipoArchivo Nombre del tipo de archivo
 * @property int $estadoTipoArchivo status del registro
 * @property string $creacionTipoArchivo fecha de creación del registro
 */
class TiposArchivos extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tiposArchivos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tipoArchivo'], 'required'],
            [['estadoTipoArchivo'], 'integer'],
            [['creacionTipoArchivo'], 'safe'],
            [['tipoArchivo'], 'string', 'max' => 80],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idTipoArchivo' => 'Id Tipo Archivo',
            'tipoArchivo' => 'Tipo Archivo',
            'estadoTipoArchivo' => 'Estado Tipo Archivo',
            'creacionTipoArchivo' => 'Creacion Tipo Archivo',
        ];
    }
}
