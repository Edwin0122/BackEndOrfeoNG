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

class FormsFonprecon extends \yii\db\ActiveRecord
{
    public $cargo;
    public $medioRespuesta;
    public $calidadCausante;
    public $tipoEmpleador;
    public $categoriaPrestacion;
    public $calidadBeneficiario;
    public $reCaptcha;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['cargo', 'medioRespuesta', 'calidadCausante', 'tipoEmpleador', 'categoriaPrestacion', 'calidadBeneficiario'], 'string'],
            // [['reCaptcha'], \kekaadrenalin\recaptcha3\ReCaptchaValidator::class, 'acceptance_score' => 0],
            [['cargo', 'medioRespuesta', 'calidadCausante', 'tipoEmpleador'], 'required'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'cargo' => '',
            'medioRespuesta' => '',
            'calidadCausante' => '',
            'tipoEmpleador' => '',
            'categoriaPrestacion' => '',
            'calidadBeneficiario' => ''
        ];
    }

}
?>
