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
namespace frontend\models;
use Yii;

class RegistroPqrs extends \yii\db\ActiveRecord
{
    public $tipoTramite; //Tipo de trámite
    public $tipoSolicitud; //Tipo de solicitud
    public $tipoClasificacion; //Tipo de Clasificación
    // public $epsRadiRadicadosDetallePqrs;
    // public $idCgCentroAtencionPqrs;

    public static function tableName()
    {
        return 'registroPqrs';
    }
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [

            [['tipoTramite', 'tipoSolicitud', 'tipoClasificacion', 'UserCode'], 'integer'],
            // [['epsRadiRadicadosDetallePqrs'], 'string'],
            // [['epsRadiRadicadosDetallePqrs'], 'required'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'tipoTramite' => '',
            'tipoSolicitud' => '',
            'tipoClasificacion' => '',
            'UserCode' => '',
            // 'epsRadiRadicadosDetallePqrs' => '',
            // 'idCgCentroAtencionPqrs' => ''
        ];
    }

}
?>
