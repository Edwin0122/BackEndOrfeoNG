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
 * This is the model class for table "rolesTipoRadicado".
 *
 * @property int $idRolTipoRadicado
 * @property int $idRol
 * @property int $idCgTipoRadicado
 *
 * @property Roles $rol
 * @property CgTiposRadicados $cgTipoRadicado
 */
class RolesTipoRadicado extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rolesTipoRadicado';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idRol', 'idCgTipoRadicado'], 'required'],
            [['idRol', 'idCgTipoRadicado'], 'integer'],
            [['idRol'], 'exist', 'skipOnError' => true, 'targetClass' => Roles::class, 'targetAttribute' => ['idRol' => 'idRol']],
            [['idCgTipoRadicado'], 'exist', 'skipOnError' => true, 'targetClass' => CgTiposRadicados::class, 'targetAttribute' => ['idCgTipoRadicado' => 'idCgTipoRadicado']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idRolTipoRadicado' => 'Id rol tipo radicado',
            'idRol' => 'Id rol',
            'idCgTipoRadicado' => 'Id tipo radicado',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getRol()
    {
        return $this->hasOne(Roles::class, ['idRol' => 'idRol']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCgTipoRadicado()
    {
        return $this->hasOne(CgTiposRadicados::class, ['idCgTipoRadicado' => 'idCgTipoRadicado']);
    }
}
