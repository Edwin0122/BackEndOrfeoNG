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
 * This is the model class for table "pruebaDynamicForms".
 *
 * @property int $id
 * @property string $nombre
 * @property int $numero
 * @property int $idRef
 * @property int $estado
 */
class PruebaDynamicForms extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pruebaDynamicForms';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'nombre', 'numero', 'idRef', 'estado'], 'required'],
            [['id', 'numero', 'idRef', 'estado'], 'integer'],
            [['nombre'], 'string', 'max' => 50],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nombre' => 'Nombre',
            'numero' => 'Numero',
            'idRef' => 'Id Ref',
            'estado' => 'Estado',
        ];
    }
}
