<?php
/**
 * Clase HelperPlantillas
 *
 * Esta clase se encarga de procesar las plantillas de documentos, extrayendo su contenido y reemplazando las variables por los datos correspondientes.
 *
 * @category     Gestion Documental
 * @package      Orfeo Cisc Sas 
 * @subpackage   Helper 
 * @author       CISC SAS (https://ciscsas.com/)
 * @since        Archivo disponible desde la version 1.0.0
 */
namespace api\components;

use api\models\RadiDocumentosPrincipales;
use Yii;

use api\components\HelperConsecutivo;
use PhpOffice\PhpWord\TemplateProcessor;
use Picqer\Barcode\BarcodeGeneratorPNG;
use api\models\CgTransaccionesRadicados;
use api\models\Clientes;
use api\models\GdExpedientesInclusion;
use api\models\NivelGeografico2;
use api\models\NivelGeografico3;
use api\models\RadiEnvios;
use api\models\RadiInformados;
use api\models\RadiInformadoCliente;
use api\models\RadiLogRadicados;
use api\models\RadiRadicados;
use api\models\RadiRadicadosAsociados;
use api\models\User;
use api\models\UserDetalles;
use api\models\GdFirmasMultiples;
use api\models\GdFirmasMultiplesAnexos;
use api\models\GdTrdDependencias;
use api\models\GdTrdSeries;
use api\models\GdTrdSubseries;
use api\models\CgRegionales;
use api\models\RadiRemitentes;
use api\models\RadiDocumentos;
use api\models\CgNumeroRadicado;
use api\models\RadiResponsables;
use api\modules\version1\controllers\radicacion\RadicadosController;
use api\models\CgEstados;
use api\models\GdTrdTiposDocumentales;
use api\models\TiposIdentificacion;
use api\models\ClientesCiudadanosDetalles;

use yii\helpers\FileHelper;

class HelperPlantillas
{

    private string $fileName;
    private string $dirFilePath;


    public function __construct($filePath)
    {

        # Aumento de memoria para procesar la escritura del archivos
        ini_set('memory_limit', '3073741824');
        ini_set('max_execution_time', 900);

        $this->dirFilePath = dirname($filePath);
        $this->fileName = basename($filePath);
    }


    private function runPdfConversion($sourceFile, $outdir)
    {
        // Escapar rutas para comandos de consola (maneja espacios en nombres de carpetas)
        $sourceFileEscaped = escapeshellarg($sourceFile);
        $outdirEscaped = escapeshellarg($outdir);

        if (PHP_OS_FAMILY === 'Windows') {
            // Ruta común de LibreOffice en Windows. 
            // Lo ideal sería que esta ruta estuviera en Yii::$app->params['path_soffice']
            $soffice = '"C:\Program Files\LibreOffice\program\soffice.exe"';
            
            // Si no existe en la ruta por defecto, intenta llamar a 'soffice' directamente 
            // (asumiendo que está en el PATH)
            if (!file_exists("C:\\Program Files\\LibreOffice\\program\\soffice.exe")) {
                $soffice = 'soffice';
            }
            
            $cmd = "$soffice --headless --convert-to pdf --outdir $outdirEscaped $sourceFileEscaped";
        } else {
            // En Linux, intentamos usar unoconvert, si falla, usamos libreoffice directo
            // Puedes priorizar uno u otro según tu servidor
            $cmd = "unoconvert --convert-to pdf $sourceFileEscaped --outdir $outdirEscaped 2>&1";
            
            // Alternativa si no usas unoconvert listener:
            // $cmd = "libreoffice --headless --convert-to pdf --outdir $outdirEscaped $sourceFileEscaped";
        }

        exec($cmd, $output, $returnVar);
        
        if ($returnVar !== 0) {
            Yii::error("Error convirtiendo PDF. Comando: $cmd. Salida: " . implode("\n", $output));
            return false;
        }

        return true;
    }

    /**
     *  Valida si la plantila existe - la convierte a texto y agrega estructura segun el esquema del documento
     */
    public function convertToText()
    {
        $tempPath = static::getTempPath($this->fileName);

        if (!HelperBodega::downloadToFile($this->dirFilePath, $this->fileName, $tempPath)['status']) {
            return [
                'status' => false,
                'message' => Yii::t('app', 'failTemplate'),
            ];
        }

        $file_ext = pathinfo($tempPath, PATHINFO_EXTENSION);

        switch ($file_ext) {
            case 'docx':
                $striped_content = static::readLocalDocx($tempPath);
                unlink($tempPath);
                break;

            case 'doc':
                # convertir archivo .doc a docx
                $rutaDocx = explode('.', $tempPath)[0];
                $file_temp_docx = "$rutaDocx.docx";
                exec("unoconvert --convert-to docx {$tempPath} $file_temp_docx");

                $striped_content = static::readLocalDocx($file_temp_docx);

                $this->fileName = pathinfo($this->fileName, PATHINFO_FILENAME) . ".docx";
                HelperBodega::saveFile($this->dirFilePath, $this->fileName, $file_temp_docx);

                # eliminar .docx temporal
                unlink($tempPath);
                unlink($file_temp_docx);
                break;

            case 'odt':
                # convertir archivo .odt a docx
                exec("unoconv  -f docx  {$tempPath}");

                $file_temp_docx = str_replace(".odt", ".docx", $tempPath);
                $striped_content = static::readLocalDocx($file_temp_docx);

                $this->fileName = pathinfo($this->fileName, PATHINFO_FILENAME) . ".docx";
                HelperBodega::saveFile($this->dirFilePath, $this->fileName, $file_temp_docx);

                # eliminar .docx temporal
                unlink($file_temp_docx);
                unlink($tempPath);
                break;

            default:
                unlink($tempPath);
                return [
                    'status' => false,
                    'message' => Yii::t('app', 'mailIncorrectFormat'),
                ];
        }

        if (empty($striped_content)) {
            return [
                'status' => false,
                'message' => Yii::t('app', 'fileNotProcessed'),
            ];
        }

        $structure_word = static::structureWord($striped_content);

        if (!is_array($structure_word)) {
            return [
                'status' => false,
                'message' => Yii::t('app', 'mailIncorrectFormat'),
            ];
        }

        return $structure_word;
    }

    /**
     *  Abre el documentos .docx y remplaza caracteres especiales y añade saltos de linea
     *  @param string $filename
     */
    private static function readLocalDocx($filename)
{
    $content = '';
    $filename = FileHelper::normalizePath($filename);

    if (!$filename || !file_exists($filename)) {
        return false;
    }

    $zipArchive = new \ZipArchive();
    $zip = $zipArchive->open($filename);

    if (!$zip || is_numeric($zip)) {
        return false;
    }

    // Array de archivos XML a procesar (body + headers + footers)
    $xmlFiles = [
        'word/document.xml',    // Cuerpo principal
        'word/header1.xml',     // Encabezado 1
        'word/header2.xml',     // Encabezado 2
        'word/header3.xml',     // Encabezado 3 (si existe)
        'word/footer1.xml',     // Pie de página 1
        'word/footer2.xml',     // Pie de página 2
        'word/footer3.xml'      // Pie de página 3 (si existe)
    ];

    for ($i = 0; $i < $zipArchive->numFiles; $i++) {
        $stat = $zipArchive->statIndex($i);
        
        // Verificar si el archivo actual está en nuestra lista de XMLs a procesar
        if (in_array($stat['name'], $xmlFiles)) {
            $xmlContent = $zipArchive->getFromIndex($stat['index']);
            
            // Aplicar las mismas transformaciones que al document.xml
            $xmlContent = str_replace('</w:r></w:p></w:tc><w:tc>', " ", $xmlContent);
            $xmlContent = str_replace('</w:r></w:p>', "\r\n", $xmlContent);
            
            // Concatenar el contenido (separando con espacios)
            $content .= ' ' . strip_tags($xmlContent);
        }
    }
    
    $zipArchive->close();

    return trim($content); // Eliminar espacios extra al inicio/final
}

    /**
     *  Limpia el formato en texto busca y remplaza segun la esctructura configurada en params
     *  @param string $striped_content
     */
    private static function structureWord($striped_content)
    {
        /** 
         * str_word_count — Devuelve información sobre las palabras utilizadas en un string
         *
         *  @param 1 - devuelve un array que contiene todas las palabras encontradas dentro del string
         *  @param charlist una lista de caracteres adicionales los cuales serán considerados como de 'palabra'.
         */
        $str_word_count = str_word_count($striped_content, 1, Yii::$app->params['charlist']);
        $structure_word = [];

        foreach ($str_word_count as $key => $text) {

            // strpos — Encuentra la posición de la primera ocurrencia de un substring en un string

            $posFirst = strpos(trim($text), Yii::$app->params['word_string_first']); // Caracter especial Inicio [ { ]
            $posSecond = strpos(trim($text), Yii::$app->params['word_string_last']); // Caracter especial Fin    [ } ]

            // Si encuentra los dos caracteres en una palabra los remplaza por un espacio vacio para agregarlos a la parte key de un array
            if ($posFirst !== false && $posSecond !== false) {
                $key_replace = substr($text, $posFirst + 1, $posSecond - $posFirst - 1);

                if (!empty($key_replace)) {
                    $structure_word[trim($key_replace)] = '';
                }

            }
        }

        return $structure_word;
    }

    public function match_template($structure_word, $idRadiRadicado, $modelRadicadoGenerado = null, $modelDestinatario = null)
    {
        //$variablesPlantilla = CgPlantillaVariables::find()->where(['estadoCgPlantillaVariable' => CgEstados::getCodigoEstado('statusTodoText', 'activo')])->all();
        $radiRadicado = RadiRadicados::find()->where(['idRadiRadicado' => $idRadiRadicado])->one();
        $radiResponsable = RadiResponsables::findOne(['idRadiRadicado' => $radiRadicado->idRadiRadicado, 'idUsersRadiResponsables' => Yii::$app->user->identity->id]);
        # Se realiza la consulta para obtener todos los remitentes que tiene un radicado.
        $modelRemitente = RadiRemitentes::findAll(['idRadiRadicado' => $radiRadicado->idRadiRadicado]);

        $HelperConsecutivo = new HelperConsecutivo();


        foreach ($structure_word as $key => $value) {

            switch ($key) {
                case 'numeroRadicado':
                    /** Validar si se generó un nuevo radicado en el proceso */
                    if ($modelRadicadoGenerado != null) {
                        $structure_word[$key] = $HelperConsecutivo->numeroRadicadoXTipoRadicadoConsultando($modelRadicadoGenerado->numeroRadiRadicado);
                    } else {
                        $structure_word[$key] = $HelperConsecutivo->numeroRadicadoXTipoRadicadoConsultando($radiRadicado->numeroRadiRadicado);
                    }
                    break;

                case 'consecutivo':
                    /** Validar si se generó un nuevo radicado en el proceso */
                    if ($modelRadicadoGenerado != null) {
                        $structure_word[$key] = $HelperConsecutivo->extraerConsecutivo($modelRadicadoGenerado->numeroRadiRadicado);
                    } else {
                        $structure_word[$key] = $HelperConsecutivo->extraerConsecutivo($radiRadicado->numeroRadiRadicado);
                    }
                    break;
                case 'fechaRadicacion':
                    $fechaFormatoDB = date("d-m-Y", strtotime($radiRadicado->creacionRadiRadicado));

                    # formato fecha
                    $dia = Yii::t('app', 'days')[date('w', strtotime($fechaFormatoDB))];
                    $mes = Yii::t('app', 'months')[date('n', strtotime($fechaFormatoDB))];

                    $explode = explode("-", $fechaFormatoDB);
                    $explodedia = explode(' ', $explode[2]);
                    if ($explodedia) {
                        $fechaRadExp = $explodedia[0];
                        $horaRadExp = isset($explodedia[1]) ? $explodedia[1] : '';
                    } else {
                        $fechaRadExp = '';
                        $horaRadExp = '';
                    }
                    // $structure_word[$key] = $explode[0] . ' ' . Yii::t('app', 'from') . ' ' . $mes . ' ' . Yii::t('app', 'of') . ' ' . $explode[2];
                    $structure_word[$key] = $explode[0] . ' ' . Yii::t('app', 'from') . ' ' . $mes . ' ' . Yii::t('app', 'of') . ' ' . $fechaRadExp . ' ' . $horaRadExp;
                    break;

                case 'numeroresolucion':
                    if ($radiRadicado->radiRadicadosResoluciones) {
                        $structure_word[$key] = $radiRadicado->radiRadicadosResoluciones->numeroRadiRadicadoResolucion;
                    }
                    break;

                case 'fecharesolucion':
                    if ($radiRadicado->radiRadicadosResoluciones) {
                        $structure_word[$key] = $radiRadicado->radiRadicadosResoluciones->fechaRadiRadicadoResolucion;
                    }
                    break;

                case 'valorresolucion':
                    if ($radiRadicado->radiRadicadosResoluciones) {
                        $structure_word[$key] = $radiRadicado->radiRadicadosResoluciones->valorRadiRadicadoResolucion;
                    }
                    break;

                case 'departamentoMunicipio':
                    $dataGeografico = [];
                    if (!empty($modelDestinatario)) {

                        $nivelGeografico2 = NivelGeografico2::findOne(['nivelGeografico2' => $modelDestinatario->idNivelGeografico2]);

                        # Municipio
                        $nivelGeografico3 = NivelGeografico3::findOne(['nivelGeografico3' => $modelDestinatario->idNivelGeografico3]);

                        # Array del departamento con el municipio del cliente
                        $dataGeografico[] = $nivelGeografico3->nomNivelGeografico3 . ' - ' . $nivelGeografico2->nomNivelGeografico2;

                    } else {

                        foreach ($modelRemitente as $dataRemitente) {

                            if ($dataRemitente->idTipoPersona != Yii::$app->params['tipoPersonaText']['funcionario']) {

                                $clientes = Clientes::findOne(['idCliente' => $dataRemitente->idRadiPersona]);

                                # Departamento
                                $nivelGeografico2 = NivelGeografico2::findOne(['nivelGeografico2' => $clientes->idNivelGeografico2]);

                                # Municipio
                                $nivelGeografico3 = NivelGeografico3::findOne(['nivelGeografico3' => $clientes->idNivelGeografico3]);

                                # Array del departamento con el municipio del cliente
                                $dataGeografico[] = $nivelGeografico3->nomNivelGeografico3 . ' - ' . $nivelGeografico2->nomNivelGeografico2;

                            } else {

                                # Se obtiene la información del usuario o funcionario
                                $modelUser = User::findOne(['id' => $dataRemitente->idRadiPersona]);
                                $idMunicipio = $modelUser->gdTrdDependencia->cgRegional->idNivelGeografico3;

                                # Municipio
                                $nivelGeografico3 = NivelGeografico3::findOne(['nivelGeografico3' => $idMunicipio]);

                                # Departamento
                                $nivelGeografico2 = NivelGeografico2::findOne(['nivelGeografico2' => $nivelGeografico3->idNivelGeografico2]);

                                # Array del departamento con el municipio del funcionario
                                $dataGeografico[] = $nivelGeografico3->nomNivelGeografico3 . ' - ' . $nivelGeografico2->nomNivelGeografico2;
                            }
                        }

                    }

                    $structure_word[$key] = implode(", ", $dataGeografico);

                    break;

                case 'remitente':
                    $nombreRemitente = [];
                    if (!empty($modelDestinatario)) {
                        // formatea nombre del remitente
                        $nombreRemitente[] = self::formatName($modelDestinatario->destinatario);
                        // $nombreRemitente[] = $modelDestinatario->destinatario;

                    } else {
                        foreach ($modelRemitente as $dataRemitente) {

                            if ($dataRemitente->idTipoPersona != Yii::$app->params['tipoPersonaText']['funcionario']) {
                                $clientes = Clientes::findOne(['idCliente' => $dataRemitente->idRadiPersona]);

                                // formatea nombre del remitente
                                $nombreRemitente[] = self::formatName($clientes->getFullName());
                                // $nombreRemitente[] = $clientes->getFullName();

                            } else {
                                $funcionario = UserDetalles::findOne(['idUser' => $dataRemitente->idRadiPersona]);

                                // formatea nombre del remitente
                                $nombreRemitente[] = self::formatName($funcionario->nombreUserDetalles . ' ' . $funcionario->apellidoUserDetalles);
                                // $nombreRemitente[] = $funcionario->nombreUserDetalles.' '.$funcionario->apellidoUserDetalles;
                            }
                        }
                    }


                    $strNombreRemitente = implode(", ", $nombreRemitente);
                    $strNombreRemitente = ucfirst($strNombreRemitente);

                    $structure_word[$key] = $strNombreRemitente;
                    break;

                case 'direccion':
                    $direccion = [];
                    if (!empty($modelDestinatario)) {
                        $direccion[] = $modelDestinatario->direccionDestinatario;
                    } else {

                        foreach ($modelRemitente as $dataRemitente) {

                            if ($dataRemitente->idTipoPersona != Yii::$app->params['tipoPersonaText']['funcionario']) {
                                $clientes = Clientes::findOne(['idCliente' => $dataRemitente->idRadiPersona]);
                                $direccion[] = $clientes->direccionCliente;

                            } else {

                                # Se obtiene la información del usuario o funcionario
                                $modelUser = User::findOne(['id' => $dataRemitente->idRadiPersona]);
                                $direccion[] = $modelUser->gdTrdDependencia->nombreGdTrdDependencia;
                            }
                        }

                    }


                    $structure_word[$key] = implode(", ", $direccion);
                    break;

                case 'asunto':
                    $structure_word[$key] = $radiRadicado->asuntoRadiRadicado;
                    break;

                case 'fechaRespuesta':

                    $fechaFormatoDB = date("d-m-Y");
                    # formato fecha 
                    $dia = Yii::t('app', 'days')[date('w', strtotime($fechaFormatoDB))];
                    $mes = Yii::t('app', 'months')[date('n', strtotime($fechaFormatoDB))];

                    $explode = explode("-", $fechaFormatoDB);

                    $structure_word[$key] = $explode[0] . ' ' . Yii::t('app', 'from') . ' ' . $mes . ' ' . Yii::t('app', 'of') . ' ' . $explode[2];
                    break;

                case 'cargo':
                    $userDetalles = UserDetalles::findOne(['idUser' => Yii::$app->user->identity->id]);
                    $structure_word[$key] = $userDetalles['cargoUserDetalles'];
                    break;

                case 'usuarioCreador':
                    $userDetalles = $radiResponsable->userIdTramitador->userDetalles;
                    $structure_word[$key] = $userDetalles['nombreUserDetalles'] . ' ' . $userDetalles['apellidoUserDetalles'];
                    break;

                case 'voBoRadicado':
                    
                    $transaccionVoBo = CgTransaccionesRadicados::findOne(['actionCgTransaccionRadicado' => 'vobo']);
                    
                    $voBoRadicados = RadiLogRadicados::findAll([
                        'idRadiRadicado' => $idRadiRadicado,
                        'idTransaccion' => $transaccionVoBo['idCgTransaccionRadicado']
                    ]);
                
                    $nombresResponsables = [];
                
                    foreach ($voBoRadicados as $voBoRadicado) {
                        if (isset($voBoRadicado->user->userDetalles)) {
                            $responsable = $voBoRadicado->user->userDetalles;
                            $nombresResponsables[] = $responsable['nombreUserDetalles'] . ' ' . $responsable['apellidoUserDetalles'];
                        }
                    }
                
                    if (!empty($nombresResponsables)) {
                        $structure_word[$key] = implode(', ', $nombresResponsables);
                    }
                
                    break;
                    

                case 'folios':
                    $structure_word[$key] = $radiRadicado['foliosRadiRadicado'];
                    break;

                case 'copia':

                    $informados_array = [];
                    $RadiInformados = RadiInformados::findAll(['idRadiRadicado' => $radiRadicado['idRadiRadicado']]);

                    foreach ($RadiInformados as $value) {

                        $userDetalles = $value->user->userDetalles;
                        $informados_array[] = $userDetalles['nombreUserDetalles'] . ' ' . $userDetalles['apellidoUserDetalles'];
                    }

                    $radiInformadoCliente = RadiInformadoCliente::find()
                        ->select(['idCliente'])
                        ->where(['idRadiRadicado' => $radiRadicado['idRadiRadicado']])
                        ->groupBy(['idCliente'])
                        ->all();

                    foreach ($radiInformadoCliente as $value) {

                        $clienteInfo = Clientes::find()->where(['idCliente' => $value['idCliente']])->one();
                        $informados_array[] = $clienteInfo['nombreCliente'];
                    }

                    $structure_word[$key] = implode(", ", $informados_array);

                    break;

                case 'email':
                    $User = User::findOne(['id' => Yii::$app->user->identity->id]);
                    $structure_word[$key] = $User['email'];
                    break;

                /*case 'tramite':
                    $structure_word[$key] = $radiRadicado->tramites['nombreCgTramite'];
                break;*/

                case 'dependenciaCreador':
                    $structure_word[$key] = $radiResponsable->idTrdDepeUserTramitador0->nombreGdTrdDependencia;
                    break;

                case 'codDependenciaCreador':
                    $structure_word[$key] = $radiResponsable->idTrdDepeUserTramitador0->codigoGdTrdDependencia;
                    break;

                case 'documento':
                    $documento = [];
                    foreach ($modelRemitente as $dataRemitente) {

                        if ($dataRemitente->idTipoPersona != Yii::$app->params['tipoPersonaText']['funcionario']) {
                            $clientes = Clientes::findOne(['idCliente' => $dataRemitente->idRadiPersona]);
                            $documento[] = $clientes->numeroDocumentoCliente;

                        } else {
                            $userDetalles = UserDetalles::findOne(['idUser' => $dataRemitente->idRadiPersona]);
                            $documento[] = $userDetalles->documento;
                        }
                    }

                    $structure_word[$key] = implode(", ", $documento);
                    break;

                case 'username':
                    $userDetalles = User::findOne(['id' => Yii::$app->user->identity->id]);
                    $structure_word[$key] = $userDetalles['username'];
                    break;

                case 'telefono':
                    $telefono = [];
                    foreach ($modelRemitente as $dataRemitente) {

                        if ($dataRemitente->idTipoPersona != Yii::$app->params['tipoPersonaText']['funcionario']) {

                            $clientes = Clientes::findOne(['idCliente' => $dataRemitente->idRadiPersona]);
                            $telefono[] = $clientes['telefonoCliente'];
                        }
                    }

                    $structure_word[$key] = implode(", ", $telefono);
                    break;

                case 'tipoPersona':
                    $structure_word[$key] = $radiRadicado->radiRemitentes->idTipoPersona0['tipoPersona'];
                    break;

                case 'tipoDocumental':
                    $structure_word[$key] = $radiRadicado->trdTipoDocumental['nombreTipoDocumental'];
                    break;

                case 'numeroExpediente':

                    $GdExpedientesInclusion = GdExpedientesInclusion::findOne(['idRadiRadicado' => $idRadiRadicado]);
                    if (isset($GdExpedientesInclusion)) {

                        $structure_word[$key] = $GdExpedientesInclusion->gdExpediente['numeroGdExpediente'];
                    }
                    break;

                case 'nombreExpediente':

                    $GdExpedientesInclusion = GdExpedientesInclusion::findOne(['idRadiRadicado' => $idRadiRadicado]);
                    if (isset($GdExpedientesInclusion)) {
                        $structure_word[$key] = $GdExpedientesInclusion->gdExpediente['nombreGdExpediente'];
                    }
                    break;

                case 'serie':

                    if ($radiRadicado->idCgTipoRadicado != Yii::$app->params['idCgTipoRadicado']['radiPqrs']) {
                        $serie = GdTrdSeries::find()->where(['idGdTrdSerie' => $radiRadicado->idGdTrdSerie])->one();
                        if ($serie != null) {
                            $structure_word[$key] = $serie->nombreGdTrdSerie;
                        }
                    } else {
                        $GdExpedientesInclusion = GdExpedientesInclusion::findOne(['idRadiRadicado' => $idRadiRadicado]);
                        if (isset($GdExpedientesInclusion)) {
                            $structure_word[$key] = $GdExpedientesInclusion->gdExpediente->gdTrdSerie['nombreGdTrdSerie'];
                        }
                    }

                    break;

                case 'codSerie':

                    if ($radiRadicado->idCgTipoRadicado != Yii::$app->params['idCgTipoRadicado']['radiPqrs']) {
                        $serie = GdTrdSeries::find()->where(['idGdTrdSerie' => $radiRadicado->idGdTrdSerie])->one();
                        if ($serie != null) {
                            $structure_word[$key] = $serie->codigoGdTrdSerie;
                        }
                    } else {
                        $GdExpedientesInclusion = GdExpedientesInclusion::findOne(['idRadiRadicado' => $idRadiRadicado]);
                        if (isset($GdExpedientesInclusion)) {
                            $structure_word[$key] = $GdExpedientesInclusion->gdExpediente->gdTrdSerie['codigoGdTrdSerie'];
                        }
                    }

                    break;

                case 'subserie':

                    if ($radiRadicado->idCgTipoRadicado != Yii::$app->params['idCgTipoRadicado']['radiPqrs']) {
                        $subserie = GdTrdSubseries::find()->where(['idGdTrdSubserie' => $radiRadicado->idGdTrdSubserie])->one();
                        if ($subserie != null) {
                            $structure_word[$key] = $subserie->nombreGdTrdSubserie;
                        }
                    } else {
                        $GdExpedientesInclusion = GdExpedientesInclusion::findOne(['idRadiRadicado' => $idRadiRadicado]);
                        if (isset($GdExpedientesInclusion)) {
                            $structure_word[$key] = $GdExpedientesInclusion->gdExpediente->gdTrdSubserie['nombreGdTrdSubserie'];
                        }
                    }

                    break;

                case 'codSubserie':

                    if ($radiRadicado->idCgTipoRadicado != Yii::$app->params['idCgTipoRadicado']['radiPqrs']) {
                        $subserie = GdTrdSubseries::find()->where(['idGdTrdSubserie' => $radiRadicado->idGdTrdSubserie])->one();
                        if ($subserie != null) {
                            $structure_word[$key] = $subserie->codigoGdTrdSubserie;
                        }
                    } else {
                        $GdExpedientesInclusion = GdExpedientesInclusion::findOne(['idRadiRadicado' => $idRadiRadicado]);
                        if (isset($GdExpedientesInclusion)) {
                            $structure_word[$key] = $GdExpedientesInclusion->gdExpediente->gdTrdSubserie['codigoGdTrdSubserie'];
                        }
                    }

                    break;

                case 'radicadoAsociado':
                    $asociados_array = [];
                    $radiRadicadosAsociados = RadiRadicadosAsociados::findAll(['idRadiCreado' => $radiRadicado['idRadiRadicado']]);

                    foreach ($radiRadicadosAsociados as $value) {
                        $asociados_array[] = $value->idRadiAsociado0['numeroRadiRadicado'] . '-' . $value->idRadiAsociado0['asuntoRadiRadicado'];
                    }

                    $structure_word[$key] = implode(", ", $asociados_array);
                    break;

                case 'medioRecepcion':
                    $structure_word[$key] = $radiRadicado->cgMedioRecepcion['nombreCgMedioRecepcion'];
                    break;

                case 'fechaVencimiento':
                    $fechaFormatoDB = date("d-m-Y", strtotime($radiRadicado->fechaVencimientoRadiRadicados));

                    # formato fecha
                    $dia = Yii::t('app', 'days')[date('w', strtotime($fechaFormatoDB))];
                    $mes = Yii::t('app', 'months')[date('n', strtotime($fechaFormatoDB))];

                    $explode = explode("-", $fechaFormatoDB);

                    $structure_word[$key] = $explode[0] . ' ' . Yii::t('app', 'from') . ' ' . $mes . ' ' . Yii::t('app', 'of') . ' ' . $explode[2];
                    break;

                case 'usuarioTramitador':
                    $usuarioTramitador = $radiResponsable->userIdTramitador->userDetalles;
                    $structure_word[$key] = $usuarioTramitador['nombreUserDetalles'] . ' ' . $usuarioTramitador['apellidoUserDetalles'];
                    break;

                case 'dependenciaTramitador':
                    $structure_word[$key] = $radiResponsable->idTrdDepeUserTramitador0['nombreGdTrdDependencia'];
                    break;

                case 'codDependenciaTramitador':
                    $structure_word[$key] = $radiResponsable->idTrdDepeUserTramitador0['codigoGdTrdDependencia'];
                    break;

                case 'numeroGuia':
                    $numeroGuia = RadiEnvios::findOne(['idRadiRadicado' => $radiRadicado['idRadiRadicado']]);
                    if (isset($numeroGuia)) {
                        $structure_word[$key] = $numeroGuia['numeroGuiaRadiEnvio'];
                    }
                    break;

                case 'empresaMensajeria':
                    $RadiEnvios = RadiEnvios::findOne(['idRadiRadicado' => $radiRadicado['idRadiRadicado']]);
                    if (isset($RadiEnvios)) {
                        $structure_word[$key] = $RadiEnvios->idCgProveedores0['nombreCgProveedor'];
                    }
                    break;

                case 'usuarioSolicitudAnulacion':

                    $transaccionVoBo = CgTransaccionesRadicados::findOne(['actionCgTransaccionRadicado' => 'annulationRequest']);
                    $annulationRequest = RadiLogRadicados::findOne([
                        'idRadiRadicado' => $idRadiRadicado,
                        'idTransaccion' => $transaccionVoBo['idCgTransaccionRadicado']
                    ]);

                    if (isset($annulationRequest)) {
                        $responsable = $annulationRequest->user->userDetalles;
                        $structure_word[$key] = $responsable['nombreUserDetalles'] . ' ' . $responsable['apellidoUserDetalles'];
                    }

                    break;

                case 'usuarioAnulacion':

                    $transaccionVoBo = CgTransaccionesRadicados::findOne(['actionCgTransaccionRadicado' => 'anulation']);
                    $anulation = RadiLogRadicados::findOne([
                        'idRadiRadicado' => $idRadiRadicado,
                        'idTransaccion' => $transaccionVoBo['idCgTransaccionRadicado']
                    ]);

                    if (isset($anulation)) {
                        $responsable = $anulation->user->userDetalles;
                        $structure_word[$key] = $responsable['nombreUserDetalles'] . ' ' . $responsable['apellidoUserDetalles'];
                    }
                    break;

                case 'usuarioEnvioCorrespondencia':
                    $RadiEnvios = RadiEnvios::findOne(['idRadiRadicado' => $radiRadicado['idRadiRadicado']]);
                    if (isset($RadiEnvios)) {
                        $structure_word[$key] = $RadiEnvios->idUser0->userDetalles['nombreUserDetalles'] . ' ' . $RadiEnvios->idUser0->userDetalles['apellidoUserDetalles'];
                    }
                    break;

                case 'tipoRadicado':
                    $structure_word[$key] = $radiRadicado->cgTipoRadicado['nombreCgTipoRadicado'];
                    break;

                case 'rutaElectronica':
                    $structure_word[$key] = null;
                    break;

                case 'cantidadAnexos':
                    /** Validar si se generó un nuevo radicado en el proceso */
                    if ($modelRadicadoGenerado != null) {
                        $structure_word[$key] = (int) RadiDocumentos::find()->where(['idRadiRadicado' => $modelRadicadoGenerado->idRadiRadicado])->count();
                    } else {
                        $structure_word[$key] = (int) RadiDocumentos::find()->where(['idRadiRadicado' => $radiRadicado->idRadiRadicado])->count();
                    }
                    break;

                case 'ciudadRegionalDepeUser':

                    $ciudadUserLogued = '';
                    $deteUserLogued = GdTrdDependencias::find()->select(['idCgRegional'])->where(['idGdTrdDependencia' => Yii::$app->user->identity->idGdTrdDependencia])->one();
                    if ($deteUserLogued != null) {
                        $regionalUserLogued = CgRegionales::find()->select(['idNivelGeografico3'])->where(['idCgRegional' => $deteUserLogued->idCgRegional])->one();
                        if ($regionalUserLogued != null) {
                            $regionalUserLogued = NivelGeografico3::find()->select(['nomNivelGeografico3'])->where(['nivelGeografico3' => $regionalUserLogued->idNivelGeografico3])->one();
                            $ciudadUserLogued = $regionalUserLogued->nomNivelGeografico3;
                        }
                    }

                    $structure_word[$key] = $ciudadUserLogued;

                    break;
                /** Espacio para la personalización del cliente */
                case 'numeroFactura':
                    $structure_word[$key] = $radiRadicado->numeroFactura;
                    break;
                case 'fechaDocumentoOriginal':
                    $structure_word[$key] = $radiRadicado->fechaDocumentoRadiRadicado;
                    break;
                case 'valorFactura':
                    $structure_word[$key] = $radiRadicado->valorFactura;
                    break;
                case 'numeroContrato':
                    $structure_word[$key] = $radiRadicado->numeroContrato;
                    break;
                /* Correo del remitente destinatario SSB*/
                case 'emailClientDest':
                    $emailClientDest = [];
                    foreach ($modelRemitente as $dataRemitente) {

                        if ($dataRemitente->idTipoPersona != Yii::$app->params['tipoPersonaText']['funcionario']) {

                            $clientes = Clientes::findOne(['idCliente' => $dataRemitente->idRadiPersona]);
                            $emailClientDest[] = $clientes['correoElectronicoCliente'];
                        }
                    }

                    $structure_word[$key] = implode(", ", $emailClientDest);
                    break;
                case 'municipio':
                    $municipio = [];
                    foreach ($modelRemitente as $dataRemitente) {

                        $clientes = Clientes::findOne(['idCliente' => $dataRemitente->idRadiPersona]);
                        if (!empty($clientes)){
                            # Municipio
                            $nivelGeografico3 = NivelGeografico3::findOne(['nivelGeografico3' => $clientes->idNivelGeografico3]);

                            $municipio[] = $nivelGeografico3->nomNivelGeografico3;
                        }  
                    }

                    $structure_word[$key] = implode(", ", $municipio);
                    break;
                case 'nit':
                    $structure_word[$key] = '';
                    $idTipoIdentificacion = Yii::$app->user->identity->id;
                    $modelTipoIdentificacion= TiposIdentificacion::findOne(['estadoTipoIdentificacion' => CgEstados::getCodigoEstado('statusTodoText', 'activo'), 'nombreTipoIdentificacion' => 'Nit']);
                    $userDetalles = ClientesCiudadanosDetalles::findOne(['idUser' => Yii::$app->user->identity->id]);
                    if (!empty($userDetalles)){
                        if ($userDetalles->idTipoIdentificacion === $modelTipoIdentificacion->idTipoIdentificacion){
                            $structure_word[$key] = 'X';
                        }
                    }
                    
                    break;
                case 'cc':
                    $structure_word[$key] = '';
                    $idTipoIdentificacion = Yii::$app->user->identity->id;
                    $modelTipoIdentificacion= TiposIdentificacion::findOne(['estadoTipoIdentificacion' => CgEstados::getCodigoEstado('statusTodoText', 'activo'), 'nombreTipoIdentificacion' => 'Cédula de Ciudadanía']);
                    $userDetalles = ClientesCiudadanosDetalles::findOne(['idUser' => Yii::$app->user->identity->id]);
                    if (!empty($userDetalles)){
                        if ($userDetalles->idTipoIdentificacion === $modelTipoIdentificacion->idTipoIdentificacion){
                            $structure_word[$key] = 'X';
                        }
                    }
                    break;
                case 'ce':
                    $structure_word[$key] = '';
                    $idTipoIdentificacion = Yii::$app->user->identity->id;
                    $modelTipoIdentificacion= TiposIdentificacion::findOne(['estadoTipoIdentificacion' => CgEstados::getCodigoEstado('statusTodoText', 'activo'), 'nombreTipoIdentificacion' => 'Cédula de Extranjería']);
                    $userDetalles = ClientesCiudadanosDetalles::findOne(['idUser' => Yii::$app->user->identity->id]);
                    if (!empty($userDetalles)){
                        if ($userDetalles->idTipoIdentificacion === $modelTipoIdentificacion->idTipoIdentificacion){
                            $structure_word[$key] = 'X';
                        }
                    }
                    break;
                case 'anexos':
                    $anexos = [];  
                    
                    $RadiDocumentos = RadiDocumentos::findAll(['idRadiRadicado' => $idRadiRadicado, 'estadoRadiDocumento' => 10]);
                    foreach ($RadiDocumentos as $value) {
                        $anexos[] = $value->nombreRadiDocumento;
                    }
                    $structure_word[$key] = implode(", ", $anexos);
                    break;
                case 'peticion':
                    $structure_word[$key] = '';                 
                    $idGdTrdTipoDocumental = $radiRadicado->idTrdTipoDocumental;
                    $modelTipoDocumental = GdTrdTiposDocumentales::findOne(['estadoTipoDocumental' => CgEstados::getCodigoEstado('statusTodoText', 'activo'), 'nombreTipoDocumental' => 'Petición de información']);
                    if (!empty($modelTipoDocumental)){
                        if ($idGdTrdTipoDocumental === $modelTipoDocumental->idGdTrdTipoDocumental){
                            $structure_word[$key] = 'X'; 
                        }
                    }
                    break;
                case 'queja':   
                    $structure_word[$key] = '';                 
                    $idGdTrdTipoDocumental = $radiRadicado->idTrdTipoDocumental;
                    $modelTipoDocumental = GdTrdTiposDocumentales::findOne(['estadoTipoDocumental' => CgEstados::getCodigoEstado('statusTodoText', 'activo'), 'nombreTipoDocumental' => 'Quejas']);
                    if (!empty($modelTipoDocumental->idGdTrdTipoDocumental)){
                        if ($idGdTrdTipoDocumental === $modelTipoDocumental->idGdTrdTipoDocumental){
                            $structure_word[$key] = 'X'; 
                        }
                    }
                    break;
                case 'reclamo':
                    $structure_word[$key] = '';   
                    $idGdTrdTipoDocumental = $radiRadicado->idTrdTipoDocumental;
                    $modelTipoDocumental = GdTrdTiposDocumentales::findOne(['estadoTipoDocumental' => CgEstados::getCodigoEstado('statusTodoText', 'activo'), 'nombreTipoDocumental' => 'Reclamos']);
                    if (!empty($modelTipoDocumental)){
                        if ($idGdTrdTipoDocumental === $modelTipoDocumental->idGdTrdTipoDocumental){
                            $structure_word[$key] = 'X'; 
                        }
                    }
                    break;
                case 'sugerencia':
                    $structure_word[$key] = '';   
                    $idGdTrdTipoDocumental = $radiRadicado->idTrdTipoDocumental;
                    $modelTipoDocumental = GdTrdTiposDocumentales::findOne(['estadoTipoDocumental' => CgEstados::getCodigoEstado('statusTodoText', 'activo'), 'nombreTipoDocumental' => 'Sugerencias']);
                    if (!empty($modelTipoDocumental)){
                        if ($idGdTrdTipoDocumental === $modelTipoDocumental->idGdTrdTipoDocumental){
                            $structure_word[$key] = 'X'; 
                        }
                    }
                    break;
                /** Fin Espacio para la personalización del cliente */
                default:
                    //$structure_word['indefinida'][] = $key;
                    break;
            }
        }

        return $structure_word;

    }

    /**
     *  Añade la estructura y valores a la plantilla seleccionada
     *  @param array $structure_word
     *  @param string $saveAs
     */
    public function TemplateProcessor($structure_word, $nombreArchivo, $rutaPlantilla, $rutaPdfCombinacion, $firmaDocumento = false, $rutaElectronica = null, $numRadiBarcode = '', $idradiDocumentoPrincipal = '', $combinacion = true, $soloConvertirDocumento = false, $trazabilidadRadicacionDocumento = false)
    {
        $tempDirPath = static::getTempDirPath();
        if (!file_exists($tempDirPath) && !FileHelper::createDirectory($tempDirPath, 0775, true)) {
            return [
                'status' => false,
                'message' => Yii::t('app', 'errorValidacion'),
                'errors' => ['error' => ['Error Directorio']],
            ];
        }

        if ($soloConvertirDocumento) {
            $templateDirPath = dirname($rutaPlantilla);
            $templateFileName = basename($rutaPlantilla);

            $file_temp_docx = static::getTempPath($templateFileName);
            HelperBodega::downloadToFile($templateDirPath, $templateFileName, $file_temp_docx);

            $templateProcessor = new TemplateProcessor($file_temp_docx);
            $file_pdf = $nombreArchivo . '.pdf';
            $rutaDocx = explode('.', $file_temp_docx)[0];

            foreach ($structure_word as $key => $value) {
                if ($key == 'codigoBarrasRadicado') {
                    $pathBarcode = "$tempDirPath/barcodeCorrespondence_$numRadiBarcode.png";
                    $barcode = new BarcodeGeneratorPNG();
                    /** Se modifica tipo, medidas estandar y color para que se genere corectamente */
                    $barcode = $barcode->getBarcode($numRadiBarcode, $barcode::TYPE_CODE_128, 2, 30, [1, 0, 0]);
                    file_put_contents($pathBarcode, $barcode);
                    $dimensionesImg = list($widthBarcode, $heightBarcode) = getimagesize($pathBarcode);
                    $templateProcessor->setImageValue('codigoBarrasRadicado', array('path' => $pathBarcode, 'width' => $widthBarcode, 'height' => $heightBarcode, 'ratio' => false));
                    unlink($pathBarcode);
                } else {
                    $templateProcessor->setValue($key, $value);
                }
            }

            if ($trazabilidadRadicacionDocumento) {
                $dimensionesImgTrazabilidadRadicacion = list($widthTrazabilidadRadicacion, $heightTrazabilidadRadicacion) = getimagesize($trazabilidadRadicacionDocumento);
                $widthTrazabilidadRadicacion = 70;
                $heightTrazabilidadRadicacion = 70;
                $templateProcessor->setImageValue("trazabilidadRadicacion", array('path' => $trazabilidadRadicacionDocumento, 'width' => $widthTrazabilidadRadicacion, 'height' => $heightTrazabilidadRadicacion, 'ratio' => false));
            }

            $templateProcessor->saveAs($file_temp_docx);

            # Convertir la plantilla generada en un archivo pdf

            $outdir = dirname($file_temp_docx);
            $this->runPdfConversion($file_temp_docx, $outdir);

            @unlink($file_temp_docx);
            if (file_exists($rutaDocx . '.pdf')) {
                HelperBodega::saveFile($rutaPdfCombinacion, $file_pdf, $rutaDocx . '.pdf');
                @unlink($rutaDocx . '.pdf');
            } else {
                return false;
            }

            return true;

        } else {
            $tempTemplatePath = static::getTempPath("template_$nombreArchivo");
            HelperBodega::downloadToFile($this->dirFilePath, $this->fileName, $tempTemplatePath);

            if ($combinacion) {

                try {
                    $zip = new \ZipArchive();
                    if ($zip->open($tempTemplatePath) === true) {
                            // Obtener contenido del archivo principal
                        $content = $zip->getFromName('word/document.xml');
                        
                        preg_match_all('/\{/', $content, $matches, PREG_OFFSET_CAPTURE);
                        preg_match_all('/\${/', $content, $matches_1, PREG_OFFSET_CAPTURE);
                        $posmenos = 0;
            
                        if (count($matches[0]) != count($matches_1[0])) {
                            $array_match = [];
            
                            foreach ($matches_1[0] as $match) {
                                $array_match[] = $match[1] + 1;
                            }
            
                            for ($i = 0; $i < count($matches[0]); $i++) {
                                $match_position = $matches[0][$i][1];
            
                                if (!in_array($match_position, $array_match)) {
                                    $content = substr_replace($content, htmlspecialchars('${', ENT_QUOTES | ENT_XML1, 'UTF-8'), $match_position + $posmenos, 1);
                                    $posmenos++;
                                }
                            }
                        }
                        $zip->addFromString('word/document.xml', $content);
                        $zip->close();
                    }
                } catch (\Exception $e) {
                    Yii::error($e->getMessage(), __METHOD__);
                    return [
                        'status' => false,
                        'message' => Yii::t('app', 'errorValidacion'),
                        'errors' => $e->getMessage(),
                    ];
                }
            }

            $templateProcessor = new TemplateProcessor($tempTemplatePath);

            # solo si es combinacion de correspondecia
            if ($combinacion) {
                # Son los items que no deben reemplazarse al hacer la combinación de correspondencia
                $exceptions = ['rutaElectronica', 'firma', 'nombreFirma', 'numeroRadicado', 'codigoBarrasRadicado', 'fechaRadicacion', 'usuarioCreador', 'dependenciaCreador', 'consecutivo', 'trazabilidadRadicacion'];

                foreach ($structure_word as $campo => $value) {
                    if (str_starts_with($campo, "firma#")) {
                        array_push($exceptions, (string) $campo);
                    }

                    if (str_starts_with($campo, "nombreFirma#")) {
                        array_push($exceptions, (string) $campo);
                    }
                }

                foreach ($structure_word as $key => $value) {
                    $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                    if (!in_array($key, $exceptions)) {
                        if ($key == 'codigoBarrasRadicado') {
                            $pathBarcode = $tempDirPath . '/barcodeCorrespondence_' . $numRadiBarcode . '.png';
                            $barcode = new BarcodeGeneratorPNG();
                            /** Se modifica tipo, medidas estandar y color para que se genere corectamente */
                            $barcode = $barcode->getBarcode($numRadiBarcode, $barcode::TYPE_CODE_128, 2, 30, [1, 0, 0]);
                            file_put_contents($pathBarcode, $barcode);
                            $dimensionesImg = list($widthBarcode, $heightBarcode) = getimagesize($pathBarcode);
                            $templateProcessor->setImageValue('codigoBarrasRadicado', array('path' => $pathBarcode, 'width' => $widthBarcode, 'height' => $heightBarcode, 'ratio' => false));
                            unlink($pathBarcode);
                        } elseif ($key == 'remitente') {
                            $value = preg_replace('/&/', 'Y', $value);
                            $templateProcessor->setValue($key, $value);
                        } elseif ($key == 'asunto') {
                            $value = preg_replace('/&/', 'Y', $value);
                            $templateProcessor->setValue($key, $value);
                        } else {
                            $templateProcessor->setValue($key, $value);
                        }
                    }
                }
            }

            # Agregar Firma
            if ($firmaDocumento != false && $combinacion == false) {
                $radiRadicadoUser = HelperQueryDb::getQuery(
                    'innerJoin',
                    RadiRadicados::find(),
                    RadiDocumentosPrincipales::tableName(),
                    ['radiRadicados' => 'idRadiRadicado', 'radiDocumentosPrincipales' => 'idRadiRadicado']
                )->where(['idradiDocumentoPrincipal' => $idradiDocumentoPrincipal])->one();

                $user = User::findOne(['id' => Yii::$app->user->identity->id]);
                $userDetalles = $user->userDetalles->nombreUserDetalles . ' ' . $user->userDetalles->apellidoUserDetalles;

                /** Definir ancho y alto de la imagen con respecto a sus dimensiones originales */
                $dimensionesImg = list($widthFirma, $heightFirma) = getimagesize($firmaDocumento);

                $height = 90;
                $width = (int) (($widthFirma * 100) / $heightFirma);

                /** */
                $firmaAsignada = false;
                $firmaNormal = false;

                $countFirmasFaltantes = GdFirmasMultiples::find()
                    ->where(['idradiDocPrincipal' => $idradiDocumentoPrincipal])
                    ->andWhere(['<>', 'estadoGdFirmaMultiple', CgEstados::getCodigoEstado('statusDocsPrincipales', 'Firmado')])
                    ->count();

                $countFirmas = GdFirmasMultiples::find()
                    ->where(['idradiDocPrincipal' => $idradiDocumentoPrincipal])
                    ->count();

                $nextFirma = $countFirmas - $countFirmasFaltantes + 1;

                $firmasMultiples = GdFirmasMultiples::find()
                    ->where(['idradiDocPrincipal' => $idradiDocumentoPrincipal])
                    ->andWhere([Yii::$app->params['like'], 'firmaGdFirmaMultiple', "firma#{$nextFirma}"])
                    ->one();

                if (isset($firmasMultiples) && $firmasMultiples->estadoGdFirmaMultiple === CgEstados::getCodigoEstado('statusDocsPrincipales', 'Combinado')) {
                    $firmaAsignada = true;
                    $variablesArray = explode(", ", $firmasMultiples->firmaGdFirmaMultiple);

                    foreach ($variablesArray as $key => $value) {

                        if (strpos($value, 'firma') !== false) {
                            /** Fin Definir ancho y alto de la imagen con respecto a sus dimensiones originales */
                            $templateProcessor->setImageValue((string) $value, array('path' => $firmaDocumento, 'width' => $width, 'height' => $height, 'ratio' => false));
                        }

                        if (strpos($value, 'nombreFirma') !== false) {
                            $templateProcessor->setValue((string) $value, $userDetalles);
                        }
                    }

                    $firmasMultiples->estadoGdFirmaMultiple = CgEstados::getCodigoEstado('statusDocsPrincipales', 'Firmado');
                    $firmasMultiples->userGdFirmaMultiple = Yii::$app->user->identity->id;
                    $firmasMultiples->save();
                }

                if ($countFirmasFaltantes == 1) {
                    # almacenar numero de firmas
                    foreach ($structure_word as $campo => $value) {
                        if ($campo == 'numeroRadicado') {
                            $templateProcessor->setValue($campo, HelperConsecutivo::numeroRadicadoXTipoRadicadoConsultando($numRadiBarcode));
                        }

                        if ($campo == 'consecutivo') {
                            $templateProcessor->setValue($campo, HelperConsecutivo::extraerConsecutivo($numRadiBarcode));
                        }

                        if ($campo == 'fechaRadicacion') {
                            $fechaFormatoDB = date("d-m-Y");
                            # formato fecha
                            $dia = Yii::t('app', 'days')[date('w', strtotime($fechaFormatoDB))];
                            $mes = Yii::t('app', 'months')[date('n', strtotime($fechaFormatoDB))];
                            $explode = explode("-", $fechaFormatoDB);
                            $explodedia = explode(' ', $explode[2]);

                            $templateProcessor->setValue($campo, $explode[0] . ' ' . Yii::t('app', 'from') . ' ' . $mes . ' ' . Yii::t('app', 'of') . ' ' . $explode[2]);
                        }

                        if ($campo == 'usuarioCreador') {
                            $userDetallesOld = UserDetalles::findOne(['idUser' => $radiRadicadoUser->user_idCreador]);
                            $templateProcessor->setValue($campo, $userDetallesOld['nombreUserDetalles'] . ' ' . $userDetallesOld['apellidoUserDetalles']);

                        }

                        if ($key == 'dependenciaCreador') {
                            $nombreDependencia = 'Sin Dependencia'; // Valor por defecto

                            // Si es un número, intentamos traer el objeto
                            if (is_numeric($modelUser)) {
                                $modelUser = \api\models\User::findOne($modelUser);
                            }

                            // Verificamos que sea un objeto y que tenga la relación 'gdTrdDependencia'
                            if (is_object($modelUser) && isset($modelUser->gdTrdDependencia)) {
                                $nombreDependencia = $modelUser->gdTrdDependencia->nombreGdTrdDependencia;
                            } 
                            // Si el modelo de usuario no tiene la relación, pero tiene el ID de dependencia directamente
                            elseif (is_object($modelUser) && isset($modelUser->idGdTrdDependencia)) {
                                $dep = \api\models\GdTrdDependencias::findOne($modelUser->idGdTrdDependencia);
                                if ($dep) {
                                    $nombreDependencia = $dep->nombreGdTrdDependencia;
                                }
                            }

                            $templateProcessor->setValue($key, $nombreDependencia);
                        }

                        if ($campo == 'codigoBarrasRadicado') {
                            $pathBarcode = $tempDirPath . '/barcodeCorrespondence_' . $numRadiBarcode . '.png';
                            $barcode = new BarcodeGeneratorPNG();
                            /** Se modifica tipo, medidas estandar y color para que se genere corectamente */
                            $barcode = $barcode->getBarcode($numRadiBarcode, $barcode::TYPE_CODE_128, 2, 30, [1, 0, 0]);
                            file_put_contents($pathBarcode, $barcode);
                            $dimensionesImg = list($widthBarcode, $heightBarcode) = getimagesize($pathBarcode);
                            $templateProcessor->setImageValue('codigoBarrasRadicado', array('path' => $pathBarcode, 'width' => $widthBarcode, 'height' => $heightBarcode, 'ratio' => false));
                            unlink($pathBarcode);
                        }
                    }
                }

                if (!$firmaAsignada) {
                    $templateProcessor->setImageValue("firma", array('path' => $firmaDocumento, 'width' => $width, 'height' => $height, 'ratio' => false));
                    $firmaNormal = true;
                }

                if ($rutaElectronica != null) {
                    $templateProcessor->setValue('rutaElectronica', $rutaElectronica);
                }

                if ($trazabilidadRadicacionDocumento) {
                    $dimensionesImgTrazabilidadRadicacion = list($widthTrazabilidadRadicacion, $heightTrazabilidadRadicacion) = getimagesize($trazabilidadRadicacionDocumento);
                    $widthTrazabilidadRadicacion = 70;
                    $heightTrazabilidadRadicacion = 70;
                    $templateProcessor->setImageValue("trazabilidadRadicacion", array('path' => $trazabilidadRadicacionDocumento, 'width' => $widthTrazabilidadRadicacion, 'height' => $heightTrazabilidadRadicacion, 'ratio' => false));
                }

            }

            # Agregar Link
            $file_temp_docx = static::getTempPath("$nombreArchivo.docx");
            $templateProcessor->saveAs($file_temp_docx);

            @unlink($tempTemplatePath);

            HelperBodega::saveFile($rutaPlantilla, "$nombreArchivo.docx", $file_temp_docx, true);

            if (isset($file_docx) && !file_exists($file_temp_docx)) {
                return [
                    'status' => false,
                    'message' => Yii::t('app', 'failTemplate'),
                ];
            }

            # Si se firma el documento el archivo se convierte en .pdf
            if ($firmaDocumento != false) {
                $templateProcessor = new TemplateProcessor($file_temp_docx);

                $tempProcdPath = static::getTempPath("proc_$nombreArchivo.docx");
                $templateProcessor->saveAs($tempProcdPath);
                HelperBodega::saveFile($rutaPdfCombinacion, "$nombreArchivo.docx", $tempProcdPath, true);
                unlink($tempProcdPath);

                $firmasMultiples = GdFirmasMultiples::find()->where(['idradiDocPrincipal' => $idradiDocumentoPrincipal])->all();

                $statusCombinado = false;

                foreach ($firmasMultiples as $key => $value) {
                    if ($value->estadoGdFirmaMultiple == CgEstados::getCodigoEstado('statusDocsPrincipales', 'Combinado')) {
                        $statusCombinado = true;
                        break;
                    }
                }

                if (!$statusCombinado || $firmaNormal) {
                    $file_pdf = $nombreArchivo . '.pdf';
                    $outdir = dirname($file_temp_docx);

                    // USAR EL MÉTODO DE LA CLASE QUE MANEJA LIBREOFFICE CORRECTAMENTE
                    if ($this->runPdfConversion($file_temp_docx, $outdir)) {
                        
                        // El conversor genera un archivo con el mismo nombre pero extensión .pdf
                        // Ejemplo: HP_2023_archivo.docx -> HP_2023_archivo.pdf
                        $generatedPdf = str_replace('.docx', '.pdf', $file_temp_docx);

                        if (file_exists($generatedPdf)) {
                            HelperBodega::saveFile($rutaPdfCombinacion, $file_pdf, $generatedPdf, true);
                            @unlink($generatedPdf);
                        } else {
                            Yii::error("El proceso runPdfConversion retornó true pero no se encontró el archivo: $generatedPdf");
                        }
                    } else {
                        Yii::error("Fallo la ejecución de runPdfConversion para el archivo: $file_temp_docx");
                    }
                }
            } else { // Sino esta en combinación y queda en .docx
                $file_pdf = $nombreArchivo . '.docx';
                HelperBodega::saveFile($rutaPdfCombinacion, $file_pdf, $file_temp_docx, true);
            }

            @unlink(filename: $file_temp_docx);

            # Elimina png QR
            if (str_ends_with($firmaDocumento, Yii::$app->params['nameFileFirmaQR'])) {
                unlink($firmaDocumento);
            }
        }

        return true;

    }

    /**
     *  Añade la estructura y valores a la plantilla seleccionada
     *  @param array $structure_word
     *  @param string $saveAs
     */
    public function TemplateProcessorAttachment($structure_word, $nombreArchivo, $rutaPlantilla, $rutaPdfCombinacion, $firmaDocumento = false, $rutaElectronica = null, $numRadiBarcode = '', $idradiDocumento = '', $combinacion = true, $soloConvertirDocumento = false, $trazabilidadRadicacionDocumento = false)
    {
        $tempDirPath = static::getTempDirPath();
        if (!file_exists($tempDirPath) && !FileHelper::createDirectory($tempDirPath, 0775, true)) {
            return [
                'status' => false,
                'message' => Yii::t('app', 'errorValidacion'),
                'errors' => ['error' => ['Error Directorio']],
            ];
        }

        if ($soloConvertirDocumento) {
            $pathDocument = $documentPathWord = Yii::getAlias('@webroot') . '/bodega/' . $rutaPdfCombinacion . '/' . $nombreArchivo;
            $documentPathWord = $pathDocument . '.docx';
            $documentPathPdf = $pathDocument . '.pdf';
            
            # Convertir la plantilla generada en un archivo pdf
            exec("unoconvert --convert-to pdf {$documentPathWord} " . $documentPathPdf);

            if (file_exists($documentPathPdf)) {
                @unlink($documentPathWord);
                return true;
            } else {
                return false;
            }

        }else {
            $modelPlantilla = RadiDocumentos::find()->where(['idRadiDocumento' => $idradiDocumento])->one();

            if (!empty($modelPlantilla)){
                $tempTemplatePath = static::getTempPath("template_$nombreArchivo");
                HelperBodega::downloadToFile($this->dirFilePath, $this->fileName, $tempTemplatePath);

                if ($combinacion) {

                    try {
                        $zip = new \ZipArchive();
                        if ($zip->open($tempTemplatePath) === true) {
                                // Obtener contenido del archivo principal
                            $content = $zip->getFromName('word/document.xml');
                            
                            preg_match_all('/\{/', $content, $matches, PREG_OFFSET_CAPTURE);
                            preg_match_all('/\${/', $content, $matches_1, PREG_OFFSET_CAPTURE);
                            $posmenos = 0;
                
                            if (count($matches[0]) != count($matches_1[0])) {
                                $array_match = [];
                
                                foreach ($matches_1[0] as $match) {
                                    $array_match[] = $match[1] + 1;
                                }
                
                                for ($i = 0; $i < count($matches[0]); $i++) {
                                    $match_position = $matches[0][$i][1];
                
                                    if (!in_array($match_position, $array_match)) {
                                        $content = substr_replace($content, htmlspecialchars('${', ENT_QUOTES | ENT_XML1, 'UTF-8'), $match_position + $posmenos, 1);
                                        $posmenos++;
                                    }
                                }
                            }
                            $zip->addFromString('word/document.xml', $content);
                            $zip->close();
                        }
                    } catch (\Exception $e) {
                        Yii::error($e->getMessage(), __METHOD__);
                        return [
                            'status' => false,
                            'message' => Yii::t('app', 'errorValidacion'),
                            'errors' => $e->getMessage(),
                        ];
                    }
                }
                
                $templateProcessor = new TemplateProcessor($tempTemplatePath);

                # solo si es combinacion de correspondecia
                if ($combinacion) {
                    # Son los items que no deben reemplazarse al hacer la combinación de correspondencia
                    // $exceptions = ['rutaElectronica', 'firma', 'nombreFirma', 'codigoBarrasRadicado', 'usuarioCreador', 'dependenciaCreador', 'consecutivo', 'trazabilidadRadicacion'];
                    $exceptions = ['rutaElectronica', 'firma', 'nombreFirma', 'codigoBarrasRadicado', 'usuarioCreador', 'dependenciaCreador', 'consecutivo', 'trazabilidadRadicacion'];


                    foreach ($structure_word as $campo => $value) {
                        if (str_starts_with($campo, "firma#")) {
                            array_push($exceptions, (string) $campo);
                        }

                        if (str_starts_with($campo, "nombreFirma#")) {
                            array_push($exceptions, (string) $campo);
                        }

                        if (str_starts_with($campo, "documento#")) {
                            array_push($exceptions, (string) $campo);
                        }

                        if (str_starts_with($campo, "fechaRevision#")) {
                            array_push($exceptions, (string) $campo);
                        }
                    }

                    foreach ($structure_word as $key => $value) {
                        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
                        if (!in_array($key, $exceptions)) {
                            if ($key == 'codigoBarrasRadicado') {
                                $pathBarcode = $tempDirPath . '/barcodeCorrespondence_' . $numRadiBarcode . '.png';
                                $barcode = new BarcodeGeneratorPNG();
                                /** Se modifica tipo, medidas estandar y color para que se genere corectamente */
                                $barcode = $barcode->getBarcode($numRadiBarcode, $barcode::TYPE_CODE_128, 2, 30, [1, 0, 0]);
                                file_put_contents($pathBarcode, $barcode);
                                $dimensionesImg = list($widthBarcode, $heightBarcode) = getimagesize($pathBarcode);
                                $templateProcessor->setImageValue('codigoBarrasRadicado', array('path' => $pathBarcode, 'width' => $widthBarcode, 'height' => $heightBarcode, 'ratio' => false));
                                unlink($pathBarcode);
                            } elseif ($key == 'remitente') {
                                $value = preg_replace('/&/', 'Y', $value);
                                $templateProcessor->setValue($key, $value);
                            } elseif ($key == 'asunto') {
                                $value = preg_replace('/&/', 'Y', $value);
                                $templateProcessor->setValue($key, $value);
                            } else {
                                $templateProcessor->setValue($key, $value);
                            }
                        }
                    }
                }
               
                # Agregar Firma
                if ($firmaDocumento != false && $combinacion == false) {

                    $user = User::findOne(['id' => Yii::$app->user->identity->id]);
                    $userDetalles = $user->userDetalles->nombreUserDetalles . ' ' . $user->userDetalles->apellidoUserDetalles;
                    $documento = $user->userDetalles->documento;
                    $fechaRevision = date('d-m-Y');

                    # formato fecha
                    $dia = Yii::t('app', 'days')[date('w', strtotime($fechaRevision))];
                    $mes = Yii::t('app', 'months')[date('n', strtotime($fechaRevision))];

                    $explode = explode("-", $fechaRevision);
                    $explodedia = explode(' ', $explode[2]);
                    if ($explodedia) {
                        $fechaRadExp = $explodedia[0];
                        $horaRadExp = isset($explodedia[1]) ? $explodedia[1] : '';
                    } else {
                        $fechaRadExp = '';
                        $horaRadExp = '';
                    }
                    $formatedDate = $explode[0] . ' ' . Yii::t('app', 'from') . ' ' . $mes . ' ' . Yii::t('app', 'of') . ' ' . $fechaRadExp . ' ' . $horaRadExp;

                    /** Definir ancho y alto de la imagen con respecto a sus dimensiones originales */
                    $dimensionesImg = list($widthFirma, $heightFirma) = getimagesize($firmaDocumento);

                    $height = 90;
                    $width = (int) (($widthFirma * 100) / $heightFirma);

                    /** */
                    $firmaAsignada = false;
                    $firmaNormal = false;

                    $countFirmasFaltantes = GdFirmasMultiplesAnexos::find()
                        ->where(['idRadiDocumento' => $idradiDocumento])
                        ->andWhere(['<>', 'estadoGdFirmaMultipleAnexos', CgEstados::getCodigoEstado('statusDocsPrincipales', 'Firmado')])
                        ->count();

                    $countFirmas = GdFirmasMultiplesAnexos::find()
                        ->where(['idRadiDocumento' => $idradiDocumento])
                        ->count();

                    $nextFirma = $countFirmas - $countFirmasFaltantes + 1;

                    $firmasMultiples = GdFirmasMultiplesAnexos::find()
                        ->where(['idRadiDocumento' => $idradiDocumento])
                        ->andWhere([Yii::$app->params['like'], 'firmaGdFirmaMultipleAnexos', "firma#{$nextFirma}"])
                        ->one();
                    
                    if (isset($firmasMultiples) && $firmasMultiples->estadoGdFirmaMultipleAnexos === CgEstados::getCodigoEstado('statusDocsPrincipales', 'Combinado')) {
                        $firmaAsignada = true;
                        $variablesArray = explode(", ", $firmasMultiples->firmaGdFirmaMultipleAnexos);

                        foreach ($variablesArray as $key => $value) {

                            if (strpos($value, 'firma') !== false) {
                                /** Fin Definir ancho y alto de la imagen con respecto a sus dimensiones originales */
                                $templateProcessor->setImageValue((string) $value, array('path' => $firmaDocumento, 'width' => $width, 'height' => $height, 'ratio' => false));
                            }

                            if (strpos($value, 'nombreFirma') !== false) {
                                $templateProcessor->setValue((string) $value, $userDetalles);
                            }

                            if (strpos($value, 'documento') !== false) {
                                $templateProcessor->setValue((string) $value, $documento);
                            }

                            if (strpos($value, 'fechaRevision') !== false) {
                                $templateProcessor->setValue((string) $value, $formatedDate);
                            }
                        }
                        
                        $firmasMultiples->estadoGdFirmaMultipleAnexos = CgEstados::getCodigoEstado('statusDocsPrincipales', 'Firmado');
                        $firmasMultiples->userGdFirmaMultipleAnexos = Yii::$app->user->identity->id;
                        $firmasMultiples->save();
                    }

                    if ($countFirmasFaltantes == 1) {
                        # almacenar numero de firmas
                        foreach ($structure_word as $campo => $value) {
                            if ($campo == 'numeroRadicado') {
                                $templateProcessor->setValue($campo, HelperConsecutivo::numeroRadicadoXTipoRadicadoConsultando($numRadiBarcode));
                            }

                            if ($campo == 'consecutivo') {
                                $templateProcessor->setValue($campo, HelperConsecutivo::extraerConsecutivo($numRadiBarcode));
                            }

                            if ($campo == 'fechaRadicacion') {
                                $fechaFormatoDB = date("d-m-Y");
                                # formato fecha
                                $dia = Yii::t('app', 'days')[date('w', strtotime($fechaFormatoDB))];
                                $mes = Yii::t('app', 'months')[date('n', strtotime($fechaFormatoDB))];
                                $explode = explode("-", $fechaFormatoDB);
                                $explodedia = explode(' ', $explode[2]);

                                $templateProcessor->setValue($campo, $explode[0] . ' ' . Yii::t('app', 'from') . ' ' . $mes . ' ' . Yii::t('app', 'of') . ' ' . $explode[2]);
                            }

                            if ($campo == 'usuarioCreador') {
                                $userDetalles = Yii::$app->user->identity->userDetalles;
                                $templateProcessor->setValue($campo, $userDetalles['nombreUserDetalles'] . ' ' . $userDetalles['apellidoUserDetalles']);
                            }

                            if ($campo == 'dependenciaCreador') {
                                $templateProcessor->setValue($campo, Yii::$app->user->identity->gdTrdDependencia->nombreGdTrdDependencia);
                            }

                            if ($campo == 'codigoBarrasRadicado') {
                                $pathBarcode = $tempDirPath . '/barcodeCorrespondence_' . $numRadiBarcode . '.png';
                                $barcode = new BarcodeGeneratorPNG();
                                /** Se modifica tipo, medidas estandar y color para que se genere corectamente */
                                $barcode = $barcode->getBarcode($numRadiBarcode, $barcode::TYPE_CODE_128, 2, 30, [1, 0, 0]);
                                file_put_contents($pathBarcode, $barcode);
                                $dimensionesImg = list($widthBarcode, $heightBarcode) = getimagesize($pathBarcode);
                                $templateProcessor->setImageValue('codigoBarrasRadicado', array('path' => $pathBarcode, 'width' => $widthBarcode, 'height' => $heightBarcode, 'ratio' => false));
                                unlink($pathBarcode);
                            }
                        }
                    }

                    if (!$firmaAsignada) {
                        $templateProcessor->setImageValue("firma", array('path' => $firmaDocumento, 'width' => $width, 'height' => $height, 'ratio' => false));
                        $firmaNormal = true;
                    }

                    if ($rutaElectronica != null) {
                        $templateProcessor->setValue('rutaElectronica', $rutaElectronica);
                    }

                    if ($trazabilidadRadicacionDocumento) {
                        $dimensionesImgTrazabilidadRadicacion = list($widthTrazabilidadRadicacion, $heightTrazabilidadRadicacion) = getimagesize($trazabilidadRadicacionDocumento);
                        $widthTrazabilidadRadicacion = 70;
                        $heightTrazabilidadRadicacion = 70;
                        $templateProcessor->setImageValue("trazabilidadRadicacion", array('path' => $trazabilidadRadicacionDocumento, 'width' => $widthTrazabilidadRadicacion, 'height' => $heightTrazabilidadRadicacion, 'ratio' => false));
                    }

                }
                
                # Agregar Link
                $file_temp_docx = static::getTempPath("$nombreArchivo.docx");

                $templateProcessor->saveAs($file_temp_docx);
            
                @unlink($tempTemplatePath);

                HelperBodega::saveFile($rutaPlantilla, "$nombreArchivo.docx", $file_temp_docx, true);

                if (isset($file_docx) && !file_exists($file_temp_docx)) {
                    return [
                        'status' => false,
                        'message' => Yii::t('app', 'failTemplate'),
                    ];
                }
                
                # Si se firma el documento el archivo se convierte en .pdf
                if ($firmaDocumento != false) {
                    $templateProcessor = new TemplateProcessor($file_temp_docx);

                    $tempProcdPath = static::getTempPath("proc_$nombreArchivo.docx");
                    $templateProcessor->saveAs($tempProcdPath);

                    HelperBodega::saveFile($rutaPdfCombinacion, "$nombreArchivo.docx", $tempProcdPath, true);
                    unlink($tempProcdPath);

                    $firmasMultiples = GdFirmasMultiplesAnexos::find()->where(['idRadiDocumento' => $idradiDocumento])->all();

                    $statusCombinado = false;

                    foreach ($firmasMultiples as $key => $value) {
                        if ($value->estadoGdFirmaMultipleAnexos == CgEstados::getCodigoEstado('statusDocsPrincipales', 'Combinado')) {
                            $statusCombinado = true;
                            break;
                        }
                    }
                } else { // Sino esta en combinación y queda en .docx
                    $file_pdf = $nombreArchivo . '.docx';
                    HelperBodega::saveFile($rutaPdfCombinacion, $file_pdf, $file_temp_docx, true);
                }

                @unlink(filename: $file_temp_docx);

                # Elimina png QR
                if (str_ends_with($firmaDocumento, Yii::$app->params['nameFileFirmaQR'])) {
                    unlink($firmaDocumento);
                }

                return true;

            }else {
                return false;
            }
        }
    }

    /**
     *  Añade la estructura y valores a la plantilla seleccionada
     *  @param array $structure_word
     *  @param string $saveAs
     */
    public function TemplateProcessorFirmaDigital($structure_word, $nombreArchivo, $rutaPlantilla, $rutaPdfCombinacion, $firmaDocumento = false, $rutaElectronica = null, $numRadiBarcode = '', $idradiDocumentoPrincipal = '', $combinacion = true)
    {
        $tempTemplatePath = static::getTempPath("template_$nombreArchivo");
        HelperBodega::downloadToFile($this->dirFilePath, $this->fileName, $tempTemplatePath);
        $templateProcessor = new TemplateProcessor($tempTemplatePath);

        //sguarin No esta entrando al if de agregar firma, no se si es necesario
        # Agregar Firma
        if ($firmaDocumento != false && $combinacion == false) {

            $user = User::findOne(['id' => Yii::$app->user->identity->id]);
            $userDetalles = $user->userDetalles->nombreUserDetalles . ' ' . $user->userDetalles->apellidoUserDetalles;

            $width = 100;
            $height = 100;

            $countFirmasFaltantes = GdFirmasMultiples::find()
                ->where(['idradiDocPrincipal' => $idradiDocumentoPrincipal])
                ->andWhere(['<>', 'estadoGdFirmaMultiple', CgEstados::getCodigoEstado('statusDocsPrincipales', 'Firmado')])
                ->count();

            # almacenar numero de firmas
            foreach ($structure_word as $campo => $value) {

                $firmasMultiples = GdFirmasMultiples::find()
                    ->where(['idradiDocPrincipal' => $idradiDocumentoPrincipal])
                    ->andWhere([Yii::$app->params['like'], 'firmaGdFirmaMultiple', $campo])
                    ->one();

                if (isset($firmasMultiples)) {

                    if ($firmasMultiples->estadoGdFirmaMultiple == CgEstados::getCodigoEstado('statusDocsPrincipales', 'Combinado')) {

                        $firmaAsignada = true;
                        $variablesArray = explode(", ", $firmasMultiples->firmaGdFirmaMultiple);

                        foreach ($variablesArray as $key => $value) {

                            if (strpos($value, 'firma') !== false) {
                                /** Fin Definir ancho y alto de la imagen con respecto a sus dimensiones originales */
                                $templateProcessor->setImageValue((string) $value, array('path' => $firmaDocumento, 'width' => $width, 'height' => $height, 'ratio' => false));
                            }

                            if (strpos($value, 'nombreFirma') !== false) {
                                $templateProcessor->setValue((string) $value, $userDetalles);
                            }
                        }

                        $firmasMultiples->estadoGdFirmaMultiple = CgEstados::getCodigoEstado('statusDocsPrincipales', 'Firmado');
                        $firmasMultiples->userGdFirmaMultiple = Yii::$app->user->identity->id;
                        $firmasMultiples->save();
                        break;
                    }

                }

                $helperConsecutivo = new HelperConsecutivo();

                if ($campo == 'numeroRadicado') {
                    $templateProcessor->setValue($campo, $helperConsecutivo->numeroRadicadoXTipoRadicadoConsultando($numRadiBarcode));
                }

                if ($campo == 'consecutivo') {
                    $templateProcessor->setValue($campo, $helperConsecutivo->extraerConsecutivo($numRadiBarcode));
                }

                if ($campo == 'codigoBarrasRadicado') {
                    $pathBarcode = static::getTempDirPath . '/barcodeCorrespondence_' . $numRadiBarcode . '.png';
                    $barcode = new BarcodeGeneratorPNG();
                    /** Se modifica tipo, medidas estandar y color para que se genere corectamente */
                    $barcode = $barcode->getBarcode($numRadiBarcode, $barcode::TYPE_CODE_128, 2, 30, [1, 0, 0]);
                    file_put_contents($pathBarcode, $barcode);
                    $dimensionesImg = list($widthBarcode, $heightBarcode) = getimagesize($pathBarcode);
                    $templateProcessor->setImageValue('codigoBarrasRadicado', array('path' => $pathBarcode, 'width' => $widthBarcode, 'height' => $heightBarcode, 'ratio' => false));
                    unlink($pathBarcode);

                }

            }

            if ($rutaElectronica != null) {
                $templateProcessor->setValue('rutaElectronica', $rutaElectronica);
            }
        }

        # Agregar Link
        $file_temp_docx = static::getTempPath("$nombreArchivo.docx");
        $templateProcessor->saveAs($file_temp_docx);
        @unlink($tempTemplatePath);

        HelperBodega::saveFile($rutaPlantilla, "$nombreArchivo.docx", $file_temp_docx);

        if (isset($file_docx) && !file_exists($file_temp_docx)) {
            return [
                'status' => false,
                'message' => Yii::t('app', 'failTemplate'),
            ];
        }

        # Si se firma el documento el archivo se convierte en .pdf
        if ($firmaDocumento != false) {
            $templateProcessor = new TemplateProcessor($file_temp_docx);

            $tempProcdPath = static::getTempPath("proc_$nombreArchivo.docx");
            $templateProcessor->saveAs($tempProcdPath);
            HelperBodega::saveFile($rutaPdfCombinacion, "$nombreArchivo.docx", $tempProcdPath);
            unlink($tempProcdPath);

            $firmasMultiples = GdFirmasMultiples::find()->where(['idradiDocPrincipal' => $idradiDocumentoPrincipal])->all();

            $statusCombinado = false;
            foreach ($firmasMultiples as $key => $value) {
                if ($value->estadoGdFirmaMultiple == CgEstados::getCodigoEstado('statusDocsPrincipales', 'Combinado')) {
                    $statusCombinado = true;
                    break;
                }
            }

            //aca es donde el archivo se convierte a pdf
            if (!$statusCombinado) {
                $file_pdf = $nombreArchivo . '.pdf';
                $tempPdfPath = static::getTempPath($file_pdf);
                $outdir = dirname($tempPdfPath);

                // USAR TU HELPER
                if ($this->runPdfConversion($file_temp_docx, $outdir)) {
                    // El archivo generado por soffice/unoconvert tendrá el mismo nombre que el fuente pero .pdf
                    $generatedPdf = str_replace('.docx', '.pdf', $file_temp_docx);
                    if (file_exists($generatedPdf)) {
                        HelperBodega::saveFile($rutaPdfCombinacion, $file_pdf, $generatedPdf);
                        @unlink($generatedPdf);
                    }
                }
            }

        } else { // Sino esta en combinación y queda en .docx

            $file_pdf = $nombreArchivo . '.docx';
            HelperBodega::saveFile($rutaPdfCombinacion, $file_pdf, $file_temp_docx);
        }

        @unlink($file_temp_docx);

        # Elimina png QR
        if (str_ends_with($firmaDocumento, Yii::$app->params['nameFileFirmaQR'])) {
            unlink($firmaDocumento);
        }

        return true;

    }

    /**
     *  Añade la estructura y valores a la plantilla seleccionada
     *  @param array $structure_word
     *  @param string $saveAs
     */
    public function TemplateProcessorSinVariables($radiplantilla, $modelDocumentos, $gdTrdDependencias, $modelUser, $modelUserDetalle)
    {
        if (is_numeric($modelUser)) {
            $modelUser = \api\models\User::findOne($modelUser);
        }
        // Se valida si el radicado que se esta procesando es un temporal o ya es uno definitivo
        if ((boolean) $radiplantilla->isRadicado == false) {

            $modelCgNumeroRadicado = CgNumeroRadicado::findOne(['estadoCgNumeroRadicado' => CgEstados::getCodigoEstado('statusTodoText', 'activo')]);
            $generateNumberFiling = RadicadosController::generateNumberFiling($radiplantilla->idCgTipoRadicado, $modelCgNumeroRadicado, $gdTrdDependencias, true);

            $radiplantilla->isRadicado = CgEstados::getCodigoEstado('statusTodoText', 'activo');
            $radiplantilla->numeroRadiRadicado = $generateNumberFiling['numeroRadiRadicado'];
            $radiplantilla->creacionRadiRadicado = date("Y-m-d H:i:s");
            $radiplantilla->user_idTramitador = $modelUser->id;

            if (!$radiplantilla->save()) {
                return false;
            }
            $numRadiBarcode = $radiplantilla->numeroRadiRadicado;
        }

        // Se procesa el documento word para poner el codigo de barras y el radicado correspondiente al documento
        $tempTemplatePath = static::getTempPath("template_$this->fileName");
        HelperBodega::downloadToFile($this->dirFilePath, $this->fileName, $tempTemplatePath);
        $templateProcessor = new TemplateProcessor($tempTemplatePath);
        $structure_word = $this->convertToText();

        foreach ($structure_word as $key => $value) {

            if ($key == 'numeroRadicado') {               
                $templateProcessor->setValue($key, HelperConsecutivo::numeroRadicadoXTipoRadicadoConsultando($numRadiBarcode), \PhpOffice\PhpWord\TemplateProcessor::SCOPE_ALL);
            }

            if ($key == 'consecutivo') {
                $templateProcessor->setValue($key, HelperConsecutivo::extraerConsecutivo($numRadiBarcode));
            }

            if ($key == 'fechaRadicacion') {
                $fechaFormatoDB = date("d-m-Y");
                # formato fecha
                $dia = Yii::t('app', 'days')[date('w', strtotime($fechaFormatoDB))];
                $mes = Yii::t('app', 'months')[date('n', strtotime($fechaFormatoDB))];
                $explode = explode("-", $fechaFormatoDB);
                $explodedia = explode(' ', $explode[2]);
                $templateProcessor->setValue($key, $explodedia[0] . ' ' . Yii::t('app', 'from') . ' ' . $mes . ' ' . Yii::t('app', 'of') . ' ' . $explode[0] . ' ' . $explodedia[1]);
            }

            if ($key == 'usuarioCreador') {
                $userDetalles = $modelUser->userDetalles;
                $templateProcessor->setValue($key, $userDetalles['nombreUserDetalles'] . ' ' . $userDetalles['apellidoUserDetalles']);
            }

            if ($key == 'dependenciaCreador') {
                $templateProcessor->setValue($key, $modelUser->gdTrdDependencia->nombreGdTrdDependencia);
            }

            if ($key == 'codigoBarrasRadicado') {
                $pathBarcode = static::getTempDirPath() . '/barcodeCorrespondence_' . $numRadiBarcode . '.png';
                $barcode = new BarcodeGeneratorPNG();
                /** Se modifica tipo, medidas estandar y color para que se genere corectamente */
                $barcode = $barcode->getBarcode($numRadiBarcode, $barcode::TYPE_CODE_128, 2, 30, [1, 0, 0]);
                file_put_contents($pathBarcode, $barcode);
                $dimensionesImg = list($widthBarcode, $heightBarcode) = getimagesize($pathBarcode);
                $templateProcessor->setImageValue('codigoBarrasRadicado', array('path' => $pathBarcode, 'width' => $widthBarcode, 'height' => $heightBarcode, 'ratio' => false));
                unlink($pathBarcode);
            }

        }

        $file_temp_docx = $tempTemplatePath;

        $rutaDocx = explode('.', $file_temp_docx)[0];

        foreach ($structure_word as $key => $value) {
            $templateProcessor->setValue($key, $value);
        }

        $templateProcessor->saveAs($file_temp_docx);
        HelperBodega::saveFile($this->dirFilePath, $this->fileName, $file_temp_docx);

        $tempPdfPath = $rutaDocx . '.pdf';

        # Convertir la plantilla generada en un archivo pdf
        exec("unoconvert --convert-to pdf {$file_temp_docx} $tempPdfPath");
        @unlink($file_temp_docx);

        if (file_exists($tempPdfPath)) {
            $pdfName = pathinfo($this->fileName, PATHINFO_FILENAME) . ".pdf";
            HelperBodega::saveFile($this->dirFilePath, $pdfName, $tempPdfPath);
            $documentoFirmar = $this->dirFilePath . "/" . $pdfName;

            unlink($tempPdfPath);
        } else {
            $documentoFirmar = $this->dirFilePath . "/" . $this->fileName;
        }

        return $documentoFirmar;

    }

    private static function getTempDirPath(): string
    {
        $path = Yii::getAlias('@webroot') . DIRECTORY_SEPARATOR . "tmp_docs";
        return FileHelper::normalizePath($path);
    }

    private static function getTempPath(string $nombreArchivo): string
    {
        $fileName = "HP_" . date('Y-m-d-H-i-s') . "_" . $nombreArchivo;
        return self::getTempDirPath() . DIRECTORY_SEPARATOR . $fileName;
    }

    protected function formatName($name)
    {
        // Lista de conectores que no deben ser capitalizados
        $lowercaseWords = ['de', 'la', 'a', 'y', 'o', 'el', 'los', 'las', 'del', 'al'];

        // Separa el nombre en palabras
        // $words = explode(' ', strtolower($name));
        $words = preg_split('/\s+/', strtolower($name), -1, PREG_SPLIT_NO_EMPTY);

        foreach ($words as $key => $word) {
            if (!in_array($word, $lowercaseWords)) {
                // Capitaliza la primera letra de cada palabra, excepto los conectores
                $words[$key] = ucfirst($word);
            }
        }

        // Une las palabras nuevamente en una sola cadena
        return implode(' ', $words);
    }

}
