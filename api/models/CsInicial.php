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
 * This is the model class for table "csInicial".
 *
 * @property int $idCsInicial
 * @property string $llaveCsInicial
 * @property string $valorCsInicial
 * @property string $creacionCsInicial
 * @property int $estadoCsInicial
 */
class CsInicial extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'csInicial';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['llaveCsInicial', 'valorCsInicial'], 'required'],
            [['creacionCsInicial'], 'safe'],
            [['estadoCsInicial'], 'integer'],
            [['llaveCsInicial'], 'string', 'max' => 50],
            [['valorCsInicial'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCsInicial' => 'Id Cs Inicial',
            'llaveCsInicial' => 'Llave Cs Inicial',
            'valorCsInicial' => 'Valor Cs Inicial',
            'creacionCsInicial' => 'Creacion Cs Inicial',
            'estadoCsInicial' => 'Estado Cs Inicial',
        ];
    }
}
