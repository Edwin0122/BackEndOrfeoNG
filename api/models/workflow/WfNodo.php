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

namespace api\models\workflow;

use yii\db\ActiveRecord;
use yii\db\StaleObjectException;

class WfNodo extends ActiveRecord
{
    public $attributes = [
        'idWfNodo',
        'idWfWorkflowNodo',
        'identificadorWfNodo',
        'descripcionWfNodo',
        'esDecisionWfNodo',
        'siguienteIdWfNodo',
        'siguienteNoIdWfNodo',
        'fechaCreacionWfNodo',
        'fechaActualizacionWfNodo'
    ];

    public static function tableName(): string
    {
        return 'wfNodos';
    }

    public function crear($request): bool|array
    {
        $this->idWfWorkflowNodo = $request['idWfWorkflowNodo'];
        $this->identificadorWfNodo = $request['identificadorWfNodo'];
        $this->descripcionWfNodo = $request['descripcionWfNodo'];
        $this->esDecisionWfNodo = $request['esDecisionWfNodo'];
        if(!$this->validate()){
            return $this->getErrors();
        }
        return $this->save();
    }
    
    public function actualizar($request): bool|array
    {
        $this->findOne($request['idWfNodo']);
        if(!empty($request['idWfWorkflowNodo'])){
            $this->idWfWorkflowNodo = $request['idWfWorkflowNodo'];
        }
        if(!empty($request['identificadorWfNodo'])){
            $this->identificadorWfNodo = $request['identificadorWfNodo'];
        }
        if(!empty($request['descripcionWfNodo'])){
            $this->descripcionWfNodo = $request['descripcionWfNodo'];
        }
        if(!empty($request['esDecisionWfNodo'])){
            $this->esDecisionWfNodo = $request['esDecisionWfNodo'];
        }
        if(!empty($request['siguienteIdwfNodo'])){
            $this->siguienteIdwfNodo = $request['siguienteIdwfNodo'];
        }
        if(!empty($request['siguienteIdNoWfNodo'])){
            $this->siguienteIdNoWfNodo = $request['siguienteIdNoWfNodo'];
        }
        $fecha_actualizacion = new \DateTimeImmutable();
        $this->fechaActualizacionWfNodo = $fecha_actualizacion->format('Y-m-d H:i:s');
        if(!$this->validate()){
            return $this->getErrors();
        }
        return $this->save();
    }
    public static function leer($request): ?WfNodo
    {
        return self::findOne($request['idWfNodo']);
    }

    /**
     * @throws StaleObjectException
     * @throws \Throwable
     */
    public static function eliminar($request)
    {
        return self::findOne($request['idWfNodo'])->delete();
    }
}