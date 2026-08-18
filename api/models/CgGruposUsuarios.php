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
 * This is the model class for table "cggruposusuarios".
 *
 * @property int $idCgGrupoUsuarios
 * @property string $nombreCgGrupoUsuarios
 * @property int $estadoCgGrupoUsuarios
 * @property string $creacionCgGrupoUsuarios
 *
 * @property Cgtiposgruposusuarios[] $cgtiposgruposusuarios
 */
class CgGruposUsuarios extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cgGruposUsuarios';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nombreCgGrupoUsuarios'], 'required'],
            [['estadoCgGrupoUsuarios'], 'integer'],
            [['creacionCgGrupoUsuarios'], 'safe'],
            [['nombreCgGrupoUsuarios'], 'string', 'max' => 80],
            [['nombreCgGrupoUsuarios'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'idCgGrupoUsuarios' => 'Id grupo usuarios',
            'nombreCgGrupoUsuarios' => 'Nombre grupo usuarios',
            'estadoCgGrupoUsuarios' => 'Estado',
            'creacionCgGrupoUsuarios' => 'Fecha creación',
        ];
    }

    /**
     * Gets query for [[Cgtiposgruposusuarios]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCgtiposGruposUsuarios()
    {
        return $this->hasMany(CgTiposGruposUsuarios::class, ['idGrupoUsuarios' => 'idCgGrupoUsuarios']);
    }
}
