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
 * This is the model class for table "tiposIdentificacion".
 *
 * @property int $idTipoIdentificacion Número único para identificar los tipos de identificación
 * @property string $nombreTipoIdentificacion Nombre del tipo de identificación
 * @property int $estadoTipoIdentificacion 0 Inactivo 10 Activo
 *
 * @property UserDetalles[] $userDetalles
 */
class TiposIdentificacion extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tiposIdentificacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreTipoIdentificacion'], 'required'],
            [['estadoTipoIdentificacion'], 'integer'],
            [['nombreTipoIdentificacion'], 'string', 'max' => 50],
            [['nombreTipoIdentificacion'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idTipoIdentificacion' => 'Id Tipo Identificacion',
            'nombreTipoIdentificacion' => 'Nombre Tipo Identificacion',
            'estadoTipoIdentificacion' => 'Estado Tipo Identificacion',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUserDetalles()
    {
        return $this->hasMany(UserDetalles::class, ['idTipoIdentificacion' => 'idTipoIdentificacion']);
    }
}
