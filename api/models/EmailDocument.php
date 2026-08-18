<?php
/**
 *
 * @category     Gestion Documental
 * @package      Orfeo Cisc Sas 
 * @subpackage   XXXX 
 * @author       CISC SAS (https://ciscsas.com/)
 * @since        Archivo disponible desde la version 1.0.0
 */

namespace api\models;

use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;

class EmailDocument extends Model
{
    public function ExtracLinksToArray($body){
        $matches = [];
        $links = [];
        $regexp = "<a\s[^>]*href=(\"??)([^\" >]*?)\\1[^>]*>(.*)<\/a>";
        if(preg_match_all("/$regexp/siU", $body, $matches)) {
            $previous_url = '';
            $scanedLinks = [];
            foreach($matches as $match){
                if(is_array($match)){
                    foreach($match as $m){
                        if(!empty($m) && $m != '"' && strpos($m, 'http') !== false && strpos($m, '</a>') === false && !strpos($m, '@')){
                            if(!in_array($m, $scanedLinks)){
                                $links[] = $m;
                                $scanedLinks[] = $m;
                            }
                        }
                    }
                }else{
                    if(!empty($match[0]) && $match[0] != '"' && strpos($match[0], 'http') !== false && strpos($match[0], '</a>') === false){
                        
                        if(!in_array($match[0], $scanedLinks)){
                            $links[] = $match[0];
                            $scanedLinks[] = $match[0];
                        }
                    }
                }
                
            }
        }
        return $links;
    }

    public function findManufacturerName($link){
        $files = [];
        $tipo = '';
        if(strpos($link, 'dropbox') !== false){
            $files['data'] =  $this->processDropbox($link);
        
        } elseif(strpos($link, 'google') !== false){
            $files['data'] = $this->processGoogleDrive($link);
            
        } elseif (strpos($link, 'box') !== false) {
            $files['data'] = $this->processBox($link);
        } elseif(strpos($link, '1drv.ms') !== false){
            $files['data'] = $this->processMicrosoftOneDrive($link);
            $files['onedrive']= true;
        } elseif(strpos($link, 'mega') !== false){
            $files['data'] = $this->processMega($link);
         }
        if (array_key_exists('data', $files)){
            if(!count($files['data'])){
                $files['mensaje'] = true;
            }
            else {
                $files['mensaje'] = false;
            }
        }
        return $files;
    }

    /**
     * procesar dropbox
     * requiere instalar rclone https://rclone.org/ sudo -v ; curl https://rclone.org/install.sh | sudo bash
     * 
     */
    private function processDropbox($link){
        $time = time();
        $urlFolder = Yii::getAlias('@webroot') . "/" .  Yii::$app->params['routeDownloads'] . "/" . date('Y'). "/megacmd/" . $time;
        if (!file_exists($urlFolder)) {
            if (!FileHelper::createDirectory($urlFolder, $mode = 0775, $recursive = true)) {
                $rutaOk = false;
            }
        }
        $answer = shell_exec("rclone copyurl $link $urlFolder -a --auto-filename");
        $filenames = []; $file = [];

        $extensions = ['.pdf', '.docx', '.doc', '.xlsx', '.xls', '.pdf', '.xml', '.csv', '.txt' ];
        
        foreach($extensions as $extension){
            $path = $urlFolder . '/*' . $extension;
            $filename = glob($path);
            
            if(count($filename) > 0){
                $fnameArray = explode('/', $filename[0]);
                $fname = $fnameArray[11];
                
                if($fname){
                    $file = [
                        "id" => $fnameArray[10],
                        "name" => $fname,
                        "filePath" => $filename[0],
                    ];
                }
                break;
            }
        }
        return $file;
    }

    /**
     * Descargar el documento de Google Drive
     *
     *
     * @param string $link
     * @return resource|false
     */
    private function processGoogleDrive($link){
        // Extraer ID de Google Drive de forma segura mediante Regex
        $fileId = '';
        if (preg_match('/[-\w]{25,}/', $link, $matches)) {
            $fileId = $matches[0];
        } else {
            return []; // No se encontró un ID válido
        }

        $url = "https://drive.google.com/uc?export=download&id=$fileId";
        $header = @get_headers($url, true);
        
        $filename = "archivo_drive";
        if($header && array_key_exists('Content-Disposition', $header)) {
            $disposition = is_array($header['Content-Disposition']) ? $header['Content-Disposition'][0] : $header['Content-Disposition'];
            if (preg_match('/filename="(.+?)"/', $disposition, $filenameMatch)) {
                $filename = $filenameMatch[1];
            }
        } else {
            // Si no hay respuesta del header, Google Drive podría estar bloqueando wget o el enlace no es público
            return [];
        }

        $time = time(); 
        $urlFolder = Yii::getAlias('@webroot') . "/" .  Yii::$app->params['routeDownloads'] . "/" . date('Y'). "/megacmd/" . $time;
        if (!file_exists($urlFolder)) {
            FileHelper::createDirectory($urlFolder, $mode = 0775, $recursive = true);
        }

        $extensions = ['.zip', '.pdf', '.docx',  '.xlsx', '.xls', '.xml', '.csv', '.txt', '.doc'];
        $extensionFinal = '.descarga';

        foreach($extensions as $ext){
            if(strpos(strtolower($filename), $ext) !== false){
                $extensionFinal = $ext;
                // Usamos escapeshellarg para seguridad en Windows/Linux
                shell_exec("cd " . escapeshellarg($urlFolder) . " && wget --no-check-certificate 'https://docs.google.com/uc?export=download&id=$fileId' -O archivoGoogleDrive$extensionFinal");
                break;
            }
        }

        $found = glob($urlFolder . DIRECTORY_SEPARATOR . 'archivoGoogleDrive*');
        if(!empty($found)){
            return [
                'id' => $time,
                'name' => "google-drive" . $extensionFinal,
                'filePath' => $found[0]
            ];
        }
        
        return []; 
    }
    /**
     * Descargar documentos por OneDrive
     * 
    **/
    private function processMicrosoftOneDrive ($link){
        $url = get_headers($link, true);
        return [];
    }

    /**
     * Descargar documentos por mega
     * Requiere instalar megatools https://mega.io/ sudo apt install megatools
    **/
    private function processMega ($link){
        $time = time();
        $urlFolder = Yii::getAlias('@webroot') . "/" .  Yii::$app->params['routeDownloads'] . "/" . date('Y'). "/megacmd/" . $time;
        if (!file_exists($urlFolder)) {
            if (!FileHelper::createDirectory($urlFolder, $mode = 0775, $recursive = true)) {
                $rutaOk = false;
            }
        }
        $answer = shell_exec("cd $urlFolder ; megadl $link ; ls");
        $filenames = []; $file = [];

        $extensions = ['.pdf', '.docx', '.doc', '.xlsx', '.xls', '.pdf', '.xml', '.zip', '.csv', '.txt' ];
        
        foreach($extensions as $extension){
            $path = $urlFolder . '/*' . $extension;
            $filename = glob($path);
            
            if(count($filename) > 0){
                $fnameArray = explode('/', $filename[0]);
                $fname = $fnameArray[11];
                
                if($fname){
                    $file = [
                        "id" => $fnameArray[10],
                        "name" => $fname,
                        "filePath" => $filename[0],
                    ];
                }
                break;
            }
        }
        return $file;
    }

}
?>