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
 * This is the model class for table "initCgCordenadasFirma".
 *
 * @property int $idInitCgCordenadaFirma
 * @property string $nombreInitCgCordenadaFirma
 * @property string $cordenadasInitCgCordenadaFirma
 * @property int $estadoInitCgCordenadaFirma
 * @property string $creacionInitCgCordenadaFirma
 */
class InitCgCordenadasFirma extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'initCgCordenadasFirma';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreInitCgCordenadaFirma', 'cordenadasInitCgCordenadaFirma'], 'required'],
            [['estadoInitCgCordenadaFirma'], 'integer'],
            [['creacionInitCgCordenadaFirma'], 'safe'],
            [['nombreInitCgCordenadaFirma'], 'string', 'max' => 250],
            [['cordenadasInitCgCordenadaFirma'], 'string', 'max' => 80],
            [['nombreInitCgCordenadaFirma'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idInitCgCordenadaFirma' => 'Id grupo usuarios',
            'nombreInitCgCordenadaFirma' => 'Nombre de la firma',
            'cordenadasInitCgCordenadaFirma' => 'Coordenadas de la firma x, y',
            'estadoInitCgCordenadaFirma' => 'Estado',
            'creacionInitCgCordenadaFirma' => 'Fecha creación',
        ];
    }
}
