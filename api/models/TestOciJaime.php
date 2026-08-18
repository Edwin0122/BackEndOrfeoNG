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
 * This is the model class for table "testOciJaime".
 *
 * @property int $id
 * @property string $nombre
 * @property string $creacion
 * @property int $estado
 */
class TestOciJaime extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'testOciJaime';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombre', 'creacion', 'estado'], 'required'],
            [['creacion'], 'safe'],
            [['estado'], 'integer'],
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
            'creacion' => 'Creacion',
            'estado' => 'Estado',
        ];
    }

    /** * @return \yii\db\Connection the database connection used by this AR class. */ 
    public static function getDb() {
        return Yii::$app->get('dbOracle');
    }
}
