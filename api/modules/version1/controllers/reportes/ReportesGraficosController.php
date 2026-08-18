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

namespace api\modules\version1\controllers\reportes;

use Yii;
use DateTime;
use IntlDateFormatter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use yii\filters\auth\CompositeAuth;
use api\components\HelperLanguageSelector;
use api\components\HelperValidatePermits;
use api\components\HelperEncryptAes;
use api\components\HelperQueryDb;
use api\components\HelperDynamicForms;

use api\models\CgReportesGraficos;
use api\models\CgEstados;
use api\models\GdTrdTiposDocumentales;
use api\models\RadiRadicados;
use api\models\CgClasificacionPqrs;
use api\models\RadiRadicadosDetallePqrs;
use api\models\CgRegionales;
use api\models\GdTrdDependencias;
use api\models\CgTiposRadicados;
use api\models\RadiResponsables;

class ReportesGraficosController extends Controller{

    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        unset($behaviors['authenticator']);
        return [
            [
                'class' => 'yii\filters\ContentNegotiator',
                'only' => ['create', 'index', 'update'],
            ],
            'corsFilter' => [
                'class' => \yii\filters\Cors::className(),
                'cors' => [
                    'Origin' => ['*'],
                    'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'OPTIONS'],
                    'Access-Control-Request-Headers' => ['*'],
                ],
            ],
            'authenticator' => [
                'class' => CompositeAuth::className(),
                'authMethods' => [
                    HttpBasicAuth::className(),
                    HttpBearerAuth::className(),
                    QueryParamAuth::className(),
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::className(),
                'actions' => [
                    'index'  => ['GET'],
                    'save-report' => ['POST'],
                    'generate-report' => ['POST'],
                ],
            ],
        ];
    }

    public function init()
    {
        parent::init();
        HelperLanguageSelector::getPreferredLanguage();
        ini_set('memory_limit', '2048M');
        ini_set('max_execution_time', '300');
    }

    /**
     * Lists all tables in reports.
     * @return mixed
     */
    public function actionIndex(){

        if (HelperValidatePermits::validateUserPermits(Yii::$app->params['permissionsSearchReport'], Yii::$app->user->identity->rol->rolesTiposOperaciones))
        {
            $modelReporte = CgReportesGraficos::find()
                ->where(['estadoCgReporteGrafico' => CgEstados::getCodigoEstado('statusTodoText', 'activo')])
            ->all();
            
            $dataReporte = [];
            foreach($modelReporte as $reporte){
                $dataReporte[] = [
                    'ruta' => $reporte->actionCgReporteGrafico,
                    'label' => $reporte->nombreCgReporteGrafico,
                    'description' => $reporte->descripcionCgReporteGrafico
                ];
            }

            Yii::$app->response->statusCode = 200;
            $response = [
                'message' => 'Ok',
                'data' => $dataReporte,
                'status' => 200,
            ];
            return HelperEncryptAes::encrypt($response, true);

        } else {
            Yii::$app->response->statusCode = 200;
            $response = [
                'message' => Yii::t('app', 'accessDenied')[1],
                'data' => [],
                'status' => Yii::$app->params['statusErrorAccessDenied'],
            ];
            return HelperEncryptAes::encrypt($response, true);
        }
    }

    public function actionIndexPqrsd($request){
        if (!empty($request)) {
            //*** Inicio desencriptación GET ***//
            $decrypted = HelperEncryptAes::decryptGET($request, true);
            if ($decrypted['status'] == true) {
                $request = $decrypted['request'];
            } else {
                $request = '';
            }
            //*** Fin desencriptación GET ***//
        } 

        $graficas = [];
        // Configurar el formateador de fecha para nombres de meses en español
        $formatter = new IntlDateFormatter('es_ES', IntlDateFormatter::FULL, IntlDateFormatter::FULL);
        $formatter->setPattern('MMMM yyyy');

        # Se reitera el $request y obtener la informacion retornada
        $dataWhere = [];
        if (is_array($request) && isset($request['filterOperation'])) {
            foreach($request['filterOperation'] as $field) {

                foreach($field as $key => $info){

                    if ($key == 'inputFilterLimit') {
                        $limitRecords = $info;
                        continue;
                    }

                    //Se valida que los campos del filtro no esten vacios y se construye $dataWhere
                    if ($key == 'fechaInicial' || $key == 'fechaFinal') {
                        if( isset($info) && $info !== null && trim($info) !== ''){
                            $dataWhere[$key] =  $info;
                        }
                    } elseif ($key == 'isRadicado') {
                        $dataWhere[$key] = $info;
                    } else {
                        if( isset($info) && $info !== null){
                            # Validacion cuando es un array
                            if(is_array($info) && !empty($info)){
                                $dataWhere[$key] = $info;
                            } elseif($info != '') { 
                                $dataWhere[$key] = $info;
                            }                            
                        }
                    }
                }
            }
        }

        # Relacionamiento de los radicados
        $tablaRadicado = RadiRadicados::tableName() . ' AS RD';
        $tablaResponsables = RadiResponsables::tableName() . ' AS TR';
        $tablaRadiDetalles = RadiRadicadosDetallePqrs::tableName() . ' AS TRDP';

        $gdTrdTiposDocumentales = GdTrdTiposDocumentales::find();
        $gdTrdTiposDocumentales = HelperQueryDb::getQuery('innerJoin', $gdTrdTiposDocumentales, 'cgTipoRadicadoDocumental', ['cgTipoRadicadoDocumental' => 'idGdTrdTipoDocumental', 'gdTrdTiposDocumentales' => 'idGdTrdTipoDocumental']);
        $gdTrdTiposDocumentales = $gdTrdTiposDocumentales->where(['cgTipoRadicadoDocumental.idCgTipoRadicado' => Yii::$app->params['CgTipoRadicado']['radiPqrs']])
        ->where(['estadoTipoDocumental' => CgEstados::getCodigoEstado('statusTodoText', 'activo')])->orderBy(['nombreTipoDocumental' => SORT_ASC])->all();
        
        $modelRegionales = CgRegionales::findAll(['estadoCgRegional' => CgEstados::getCodigoEstado('statusTodoText', 'activo')]);

        $relationFile = (new \yii\db\Query())
            ->from($tablaRadicado);
        $relationFile = HelperQueryDb::getQuery('innerJoinAlias', $relationFile, $tablaResponsables, ['RD' => 'idRadiRadicado', 'TR' => 'idRadiRadicado']);
        $relationFile = HelperQueryDb::getQuery('innerJoinAlias', $relationFile, $tablaRadiDetalles, ['RD' => 'idRadiRadicado', 'TRDP' => 'idRadiRadicado']);

        # Se reitera $dataWhere para solo obtener los campos con datos
        $fechaInicio = new \DateTime(); $fechaFin = new \DateTime();
        foreach ($dataWhere as $field => $value) {

            switch ($field) {
                case 'fechaInicial':
                    $fechaInicio = new DateTime(trim($value));
                    break;
                case 'fechaFinal':
                    $fechaFin = new DateTime(trim($value));
                    break;
                case 'idGdTrdDependencia';
                    if ($dataWhere['estadoGdTrdDependencia'] == CgEstados::getCodigoEstado('statusTodoText', 'activo')) {
                        $relationFile->andWhere(['TR.idDepeRadiResponsables' =>  $value]);
                    } else if ($dataWhere['estadoGdTrdDependencia'] == CgEstados::getCodigoEstado('statusTodoText', 'inactivo')) {
                        $relationFile->andWhere(['RD.idTrdDepeUserCreador' =>  $value]);
                    }
                    break;
            }
        }
        $firstDayOfMonth = $fechaInicio->modify('first day of this month')->format('Y-m-01 00:00:00');
        $lastDayOfMonth = $fechaFin->modify('last day of this month')->format('Y-m-t 23:59:59');
        $relationFile->andWhere(['idCgTipoRadicado' => Yii::$app->params['CgTiposRadicadosText']['Pqrsd']]);
        $relationFile->andWhere(['between', 'RD.creacionRadiRadicado', $firstDayOfMonth, $lastDayOfMonth]);

        //CREACION DE LAS TABLAS
        $graficas[0]['title'] = Yii::t('app', 'Nombregrafica3');
        $graficas[0]['tipo'] = 'bar';
        $graficas[0]['series'][0]['name'] = 'Pendientes';
        $graficas[0]['series'][1]['name'] = 'Finalizados';
        $graficas[0]['series'][2]['name'] = 'Vencidos';

        foreach ($gdTrdTiposDocumentales as $documentales) {

            //asignacion de variables para filtros adicionales
            $File1 = clone $relationFile; $File2 = clone $relationFile; $File3 = clone $relationFile;

            $graficas[0]['categories'][] = $documentales->nombreTipoDocumental;
            $graficas[0]['series'][0]['data'][] = $File1
                ->andWhere(['>', 'RD.fechaVencimientoRadiRadicados', date("Y-m-d H:i:s")])
                ->andWhere(['<>', 'RD.estadoRadiRadicado', CgEstados::getCodigoEstado('statusTodoText', 'Finalizado')])
                ->andWhere(['RD.idTrdTipoDocumental' => $documentales->idGdTrdTipoDocumental])
                ->count();

            $graficas[0]['series'][1]['data'][] = $File2
                ->andWhere(['RD.estadoRadiRadicado' => CgEstados::getCodigoEstado('statusTodoText', 'Finalizado')])
                ->andWhere(['RD.idTrdTipoDocumental' => $documentales->idGdTrdTipoDocumental])
                ->count();

            $graficas[0]['series'][2]['data'][] = $File3
                ->andWhere(['<=', 'RD.fechaVencimientoRadiRadicados', date("Y-m-d H:i:s")])
                ->andWhere(['<>', 'RD.estadoRadiRadicado', CgEstados::getCodigoEstado('statusTodoText', 'Finalizado')])
                ->andWhere(['RD.idTrdTipoDocumental' => $documentales->idGdTrdTipoDocumental])
                ->count();
        }

        $i=1;
        foreach ($gdTrdTiposDocumentales as $documentales) {

            $graficas[$i]['title'] = Yii::t('app', 'Nombregrafica4', ['nombre' => $documentales->nombreTipoDocumental]);
            $graficas[$i]['tipo'] = 'bar';
            $graficas[$i]['series'][0]['name'] = '';

            $Clasificaciones = CgClasificacionPqrs::find()
            ->where(['estadoCgClasificacionPqrs' => CgEstados::getCodigoEstado('statusTodoText', 'activo')])
            ->andwhere(['idGdTrdTipoDocumental' => $documentales->idGdTrdTipoDocumental])
            ->all();

            foreach ($Clasificaciones as $clasificacion) {
                $File1 = clone $relationFile;
                $graficas[$i]['categories'][] = $clasificacion->nombreCgClasificacionPqrs;
                $graficas[$i]['series'][0]['data'][] = $File1
                    ->andWhere(['TRDP.idCgClasificacionPqrs' => $clasificacion->idCgClasificacionPqrs])
                    ->count();
            }
            $i++;
        }
        $j = 0;
        $graficas[$i]['title'] = Yii::t('app', 'Nombregrafica5');
        $graficas[$i]['tipo'] = 'bar';
        foreach ($modelRegionales as $Regional) {
            $graficas[$i]['series'][$j]['name'] = $Regional->nombreCgRegional;
            $x=0;
            foreach ($gdTrdTiposDocumentales as $documentales) {
                $graficas[$i]['categories'][$x] = $documentales->nombreTipoDocumental;
                $File1 = clone $relationFile;
                $graficas[$i]['series'][$j]['data'][$x] = $File1
                    ->andWhere(['<>', 'RD.estadoRadiRadicado', CgEstados::getCodigoEstado('statusTodoText', 'Finalizado')])
                    ->andWhere(['RD.idTrdTipoDocumental' => $documentales->idGdTrdTipoDocumental])
                    ->count();
                $x++;
            }
            $j++;
        }

        // Validar que el formulario exista
        $formType = HelperDynamicForms::setListadoBD('indexReporGraficos');
        $limitRecords = Yii::$app->params['limitRecords'];

        Yii::$app->response->statusCode = 200;
        $response = [
            'message' => 'Ok',
            'data' => $graficas,
            'filtersData' => HelperDynamicForms::setInputLimit($formType, $limitRecords),
            'status' => 200,
        ];
        return HelperEncryptAes::encrypt($response, true);
    }

    public function actionIndexGeneral($request){
        if (!empty($request)) {
            //*** Inicio desencriptación GET ***//
            $decrypted = HelperEncryptAes::decryptGET($request, true);
            if ($decrypted['status'] == true) {
                $request = $decrypted['request'];
            } else {
                $request = '';
            }
            //*** Fin desencriptación GET ***//
        } 

        $graficas = [];
        // Configurar el formateador de fecha para nombres de meses en español
        $formatter = new IntlDateFormatter('es_ES', IntlDateFormatter::FULL, IntlDateFormatter::FULL);
        $formatter->setPattern('MMMM yyyy');

        # Se reitera el $request y obtener la informacion retornada
        $dataWhere = [];
        if (is_array($request) && isset($request['filterOperation'])) {
            foreach($request['filterOperation'] as $field) {

                foreach($field as $key => $info){

                    if ($key == 'inputFilterLimit') {
                        $limitRecords = $info;
                        continue;
                    }

                    //Se valida que los campos del filtro no esten vacios y se construye $dataWhere
                    if ($key == 'fechaInicial' || $key == 'fechaFinal') {
                        if( isset($info) && $info !== null && trim($info) !== ''){
                            $dataWhere[$key] =  $info;
                        }
                    } elseif ($key == 'isRadicado') {
                        $dataWhere[$key] = $info;
                    } else {
                        if( isset($info) && $info !== null){
                            # Validacion cuando es un array
                            if(is_array($info) && !empty($info)){
                                $dataWhere[$key] = $info;
                            } elseif($info != '') { 
                                $dataWhere[$key] = $info;
                            }                            
                        }
                    }
                }
            }
        }

        # Relacionamiento de los radicados
        $tablaRadicado = RadiRadicados::tableName() . ' AS RD';
        $tablaResponsables = RadiResponsables::tableName() . ' AS TR';

        $modelTipoRadicados = CgTiposRadicados::findAll(['estadoCgTipoRadicado' => CgEstados::getCodigoEstado('statusTodoText', 'activo')]);
        $relationFile = (new \yii\db\Query())
            ->from($tablaRadicado);
            $relationFile = HelperQueryDb::getQuery('innerJoinAlias', $relationFile, $tablaResponsables, ['RD' => 'idRadiRadicado', 'TR' => 'idRadiRadicado']);

        # Se reitera $dataWhere para solo obtener los campos con datos
        $fechaInicio = new \DateTime(); $fechaFin = new \DateTime();
        foreach ($dataWhere as $field => $value) {

            switch ($field) {
                case 'fechaInicial':
                    $fechaInicio = new DateTime(trim($value));
                    break;
                case 'fechaFinal':
                    $fechaFin = new DateTime(trim($value));
                    break;
                case 'idGdTrdDependencia';
                    if ($dataWhere['estadoGdTrdDependencia'] == CgEstados::getCodigoEstado('statusTodoText', 'activo')) {
                        $relationFile->andWhere(['TR.idDepeRadiResponsables' =>  $value]);
                    } else if ($dataWhere['estadoGdTrdDependencia'] == CgEstados::getCodigoEstado('statusTodoText', 'inactivo')) {
                        $relationFile->andWhere(['RD.idTrdDepeUserCreador' =>  $value]);
                    }
                    break;
            }
        }
        // Obtener el primer y último día del mes
        $diferencia = $fechaInicio->diff($fechaFin);
        $mesesTotales = ($diferencia->y * 12) + $diferencia->m;
        $arrayDatos = [];
        
        $i = 0;
        foreach ($modelTipoRadicados as $tipoRadicados) {
            $graficas[$i]['title'] = "Radicado de ". $tipoRadicados->nombreCgTipoRadicado;
            $graficas[$i]['tipo'] = 'bar';
            $graficas[$i]['series'][0]['name'] = 'Pendientes';
            $graficas[$i]['series'][0]['color'] = Yii::$app->params['ColorCharts'][0];
            $graficas[$i]['series'][1]['name'] = 'Finalizados';
            $graficas[$i]['series'][1]['color'] = Yii::$app->params['ColorCharts'][1];
            $graficas[$i]['series'][2]['name'] = 'Vencidos';
            $graficas[$i]['series'][2]['color'] = Yii::$app->params['ColorCharts'][2];
            $count = []; $NameMounth = [];

            // Iterar sobre los últimos 6 meses
            for ($j = 0; $j <= $mesesTotales; $j++) {
                $clonedDate = (clone $fechaFin)->modify("-{$j} month");
                // Obtener el primer y último día del mes
                $firstDayOfMonth = $clonedDate->modify('first day of this month')->format('Y-m-01 00:00:00');
                $lastDayOfMonth = $clonedDate->modify('last day of this month')->format('Y-m-t 23:59:59');
                $NameMounth[] = $formatter->format($clonedDate);

                //asignacion de variables para filtros adicionales
                $File1 = clone $relationFile; $File2 = clone $relationFile; $File3 = clone $relationFile;
                $count[0][$j] = $File1
                    ->andWhere(['between', 'RD.creacionRadiRadicado', $firstDayOfMonth, $lastDayOfMonth])
                    ->andWhere(['>', 'RD.fechaVencimientoRadiRadicados', date("Y-m-d H:i:s")])
                    ->andWhere(['<>', 'RD.estadoRadiRadicado', CgEstados::getCodigoEstado('statusTodoText', 'Finalizado')])
                    ->andWhere(['RD.idCgTipoRadicado' => $tipoRadicados->idCgTipoRadicado])
                    ->count();
                
                $count[1][$j] = $File2
                    ->andWhere(['between', 'RD.creacionRadiRadicado', $firstDayOfMonth, $lastDayOfMonth])
                    ->andWhere(['RD.estadoRadiRadicado' => CgEstados::getCodigoEstado('statusTodoText', 'Finalizado')])
                    ->andWhere(['RD.idCgTipoRadicado' => $tipoRadicados->idCgTipoRadicado])
                    ->count();

                $count[2][$j] = $File3
                    ->andWhere(['between', 'RD.creacionRadiRadicado', $firstDayOfMonth, $lastDayOfMonth])
                    ->andWhere(['<=', 'RD.fechaVencimientoRadiRadicados', date("Y-m-d H:i:s")])
                    ->andWhere(['<>', 'RD.estadoRadiRadicado', CgEstados::getCodigoEstado('statusTodoText', 'Finalizado')])
                    ->andWhere(['RD.idCgTipoRadicado' => $tipoRadicados->idCgTipoRadicado])
                    ->count();

                if ($j == 0) {
                    $arrayDatos[] = $count[0][$j];
                }
            }
            $graficas[$i]['categories'] = array_reverse($NameMounth);
            $graficas[$i]['series'][0]['data'] = array_reverse($count[0]);
            $graficas[$i]['series'][1]['data'] = array_reverse($count[1]);
            $graficas[$i]['series'][2]['data'] = array_reverse($count[2]);

            $i++;
        }

        //graficas indicativas
        $graficas[$i]['title'] = Yii::t('app', 'Nombregrafica9');
        $graficas[$i]['tipo'] = 'radar';
        $graficas[$i]['categories'] = ['Activo', 'Respuesta Parcial', 'Entregado', 'Finalizado', 'Devuelto', 'Listo para enviar'];

        $graficas[$i+1]['title'] = Yii::t('app', 'Nombregrafica10');
        $graficas[$i+1]['tipo'] = 'pie';

        $graficas[$i+2]['title'] = Yii::t('app', 'Nombregrafica11');
        $graficas[$i+2]['tipo'] = 'bar';

        //configuracion rango de fechas
        $firstDayOfMonth = $fechaInicio->modify('first day of this month')->format('Y-m-01 00:00:00');
        $lastDayOfMonth = $fechaFin->modify('last day of this month')->format('Y-m-t 23:59:59');

        $j = 0;
        foreach ($modelTipoRadicados as $tipoRadicado) {
            $File = clone $relationFile; $Files = clone $relationFile;
            $graficas[$i+2]['categories'][$j] = $tipoRadicado->nombreCgTipoRadicado;
            $graficas[$i+2]['series'][0]['data'][$j] = $File->andwhere(['between', 'RD.creacionRadiRadicado', $firstDayOfMonth, $lastDayOfMonth])
                ->andWhere(['RD.estadoRadiRadicado' => CgEstados::getCodigoEstado('statusTodoText', 'Activo')])
                ->andWhere(['RD.idCgTipoRadicado' => $tipoRadicado->idCgTipoRadicado])
                ->andWhere(['RD.user_idTramitadorOld' => null])
                ->count();

            //grafico polar
            $graficas[$i]['series'][$j]['name'] = $tipoRadicado->nombreCgTipoRadicado;
            $graficas[$i]['series'][$j]['color'] = Yii::$app->params['ColorCharts'][$j];
            $Files->andwhere(['between', 'RD.creacionRadiRadicado', $firstDayOfMonth, $lastDayOfMonth])
                ->andWhere(['>', 'RD.fechaVencimientoRadiRadicados', date("Y-m-d H:i:s")])
                ->andWhere(['RD.idCgTipoRadicado' => $tipoRadicado->idCgTipoRadicado]);

            for ($x = 0; $x<count($graficas[$i]['categories']); $x++) {
                $relationFinal = clone $Files;
                if ($graficas[$i]['categories'][$x] == "Respuesta Parcial" || $graficas[$i]['categories'][$x] == "Listo para enviar"){
                    $estado = ($graficas[$i]['categories'][$x] == "Respuesta Parcial") ? 'RespuestaParcial': 'ListoEnvio';
                } else { $estado = $graficas[$i]['categories'][$x]; }
                
                $graficas[$i]['series'][$j]['data'][] = $relationFinal->andWhere(['RD.estadoRadiRadicado' => CgEstados::getCodigoEstado('statusTodoText', $estado)])
                    ->count();
            }
            $j++;
        }

        // Calcular porcentajes
        $sumaTotal = array_sum($arrayDatos);
        $sumaTotal = ($sumaTotal > 0) ? $sumaTotal : 1;
        $nombresRadicados = $graficas[$i+2]['categories'];

        $porcentajes = array_map(function($num) use ($sumaTotal) {
            return ($num / $sumaTotal) * 100;
        }, $arrayDatos);

        $graficas[$i+1]['series'][0]['name'] = 'activos';
        $graficas[$i+2]['series'][0]['name'] = 'sin procesar';
        $graficas[$i+2]['series'][0]['color'] = Yii::$app->params['ColorCharts'][2];

        for ($y = 0; $y < $j; $y++) {
            $graficas[$i+1]['categories'][] =  $nombresRadicados[$y];
            $graficas[$i+1]['series'][0]['data'][] = round($porcentajes[$y]);
            $graficas[$i+1]['series'][0]['color'][] = Yii::$app->params['ColorCharts'][$y];
        }

        // Validar que el formulario exista
        $formType = HelperDynamicForms::setListadoBD('indexReporGraficosGeneral');
        $limitRecords = Yii::$app->params['limitRecords'];

        Yii::$app->response->statusCode = 200;
        $response = [
            'message' => 'Ok',
            'data' => $graficas,
            'filtersData' => HelperDynamicForms::setInputLimit($formType, $limitRecords),
            'status' => 200,
        ];
        return HelperEncryptAes::encrypt($response, true);
    }
}
