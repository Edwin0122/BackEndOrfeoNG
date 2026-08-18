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
 * This is the model class for table "rolesTipoDocumental".
 *
 * @property int $idRolTipoDocumental Número único de la tabla
 * @property int $idRol Número que indica el rol
 * @property int $idGdTrdTipoDocumental Número que indica el tipo documental
 *
 * @property GdTrdTiposDocumentales $idGdTrdTipoDocumental0
 * @property Roles $idRol0
 */
class RolesTipoDocumental extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rolesTipoDocumental';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idRol', 'idGdTrdTipoDocumental'], 'required'],
            [['idRol', 'idGdTrdTipoDocumental'], 'integer'],
            [['idGdTrdTipoDocumental'], 'exist', 'skipOnError' => true, 'targetClass' => GdTrdTiposDocumentales::class, 'targetAttribute' => ['idGdTrdTipoDocumental' => 'idGdTrdTipoDocumental']],
            [['idRol'], 'exist', 'skipOnError' => true, 'targetClass' => Roles::class, 'targetAttribute' => ['idRol' => 'idRol']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idRolTipoDocumental' => 'Id rol tipo documental',
            'idRol' => 'Número que indica el rol',
            'idGdTrdTipoDocumental' => 'Número que indica el tipo documental',
        ];
    }

    /**
     * Gets query for [[IdGdTrdTipoDocumental0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdGdTrdTipoDocumental0()
    {
        return $this->hasOne(GdTrdTiposDocumentales::class, ['idGdTrdTipoDocumental' => 'idGdTrdTipoDocumental']);
    }

    /**
     * Gets query for [[IdRol0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdRol0()
    {
        return $this->hasOne(Roles::class, ['idRol' => 'idRol']);
    }
}
