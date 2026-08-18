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
 * This is the model class for table "cgtiposgruposusuarios".
 *
 * @property int $idCgTipoGrupoUsuarios
 * @property int $idCgGrupoUsuarios
 * @property int $idUser
 *
 * @property CgGruposusuarios $idGrupoUsuarios
 * @property idUser $idUser
 */
class CgTiposGruposUsuarios extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgTiposGruposUsuarios';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['idCgGrupoUsuarios', 'idUser'], 'required'],
            [['idCgGrupoUsuarios', 'idUser'], 'integer'],
            [['idCgGrupoUsuarios'], 'exist', 'skipOnError' => true, 'targetClass' => CgGruposUsuarios::class, 'targetAttribute' => ['idCgGrupoUsuarios' => 'idCgGrupoUsuarios']],
            [['idUser'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['idUser' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgTipoGrupoUsuarios' => 'Id tipo grupo usuarios',
            'idCgGrupoUsuarios' => 'Id grupo usuario',
            'idUser' => 'Id usuario',
        ];
    }

    /**
     * Gets query for [[IdGrupoUsuarios0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGrupoUsuarios()
    {
        return $this->hasOne(CgGruposUsuarios::class, ['idCgGrupoUsuarios' => 'idCgGrupoUsuarios']);
    }

    /**
     * Gets query for [[IdUser0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'idUser']);
    }
}
