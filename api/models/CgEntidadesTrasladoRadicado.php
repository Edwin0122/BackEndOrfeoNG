<?php
/**
 * Modelo de CgEntidadesTrasladoRadicados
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

 class CgEntidadesTrasladoRadicado extends \yii\db\ActiveRecord
 {
        /**
         * {@inheritdoc}
         */
        public static function tableName()
        {
            return 'cgEntidadesTrasladoRadicado';
        }

        /**
         * {@inheritdoc}
         */
        public function rules()
        {
            return [
                [['nombreEntidad'], 'required'],
            ];
        }

        /**
         * {@inheritdoc}
         */
        public function attributeLabels()
        {
            return [
                'nombreEntidad' => 'Nombre entidad',
                'estadoCgEntidadesTrasladoRadicado' => 'Estado',
                'idCgEntidadestrasladoRadicado' => 'Id dependencias traslado radicado',
            ];
        }
 }
 