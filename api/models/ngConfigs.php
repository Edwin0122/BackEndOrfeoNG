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
 * This is the model class for table "ng_configs".
 *
 * @property int $id Id configuracion
 * @property string $context  base delmodulo de configuracion
 * @property int $name nombre del modulo
 * @property string $value el valor del modulo
 */
class ngConfigs extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'ng_configs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['module', 'name', 'value'], 'required'],
            [['module', 'name', 'value'], 'string', 'max' => 150]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Id configuracion',
            'module' => 'base del modulo',
            'name' => 'nombre del modulo',
            'value' => 'valor del modulo',
            
        ];
    }
}
