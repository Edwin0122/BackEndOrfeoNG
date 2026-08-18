<?php

namespace api\components\storage;

use yii\helpers\FileHelper;
use yii\web\UploadedFile;
use Yii;

class Local extends StorageInterface
{
    private $basePath;

    public function __construct($basePath)
    {
        $this->basePath = $basePath;
    }

    public function download(string $filePath, string $fileName): string|false
    {
        $fullPath = $this->getFileFullPath($filePath, $fileName);

        if (file_exists($fullPath)) {
            return file_get_contents($fullPath);
        } else {
            return false;
        }
    }

    public function exists(string $filePath, string $fileName): bool
    {
        $fullPath = $this->getFileFullPath($filePath, $fileName);

        return file_exists($fullPath);
    }

    public function saveUploadedFile(string $filePath, string $fileName, UploadedFile $fileUpload, bool $overwrite = false): bool
    {
        if (!$this->createDirectory($filePath)) {
            return false;
        }

        $fullPath = $this->getFileFullPath($filePath, $fileName);

        if ($overwrite || !file_exists($fullPath)) {
            return $fileUpload->saveAs($fullPath, false);
        } else {
            return true;
        }
    }

    public function saveFile(string $filePath, string $fileName, string $sourceFileFullPath, bool $overwrite = false): bool
    {
        if (!$this->createDirectory($filePath)) {
            return false;
        }

        $fullPath = $this->getFileFullPath($filePath, $fileName);

        if ($overwrite && file_exists($fullPath)) {
            @unlink($fullPath);
        }

        if (file_exists($fullPath)) {
            return true;
        } else {
            return @copy($sourceFileFullPath, $fullPath);
        }
    }

    public function saveContent(string $filePath, string $fileName, string $content, bool $overwrite = false): bool
    {
        if (!$this->createDirectory($filePath)) {
            return false;
        }

        $fullPath = $this->getFileFullPath($filePath, $fileName);

        if (!file_exists($fullPath) || $overwrite) {
            return file_put_contents($fullPath, $content) !== false;
        } else {
            return true;
        }
    }

    public function delete($filePath, $fileName): bool
    {
        $fullPath = $this->getFileFullPath($filePath, $fileName);
        if (file_exists($fullPath)) {
            return @unlink($fullPath);
        } else {
            return true;
        }
    }

    public function addLink(string $originalPath, string $newPath, string $fileName): bool
    {
        // Asegurar que el directorio de destino exista
        if (!$this->createDirectory($newPath)) {
            return false;
        }

        $target = $this->getFileFullPath($originalPath, $fileName);
        $link = $this->getFileFullPath($newPath, $fileName);

        // Lógica para WINDOWS (reemplazar symlink por copy)
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            if (file_exists($link)) {
                return true; 
            }
            if (!file_exists($target)) {
                // Usamos \Yii para asegurar que encuentre la clase global si no se importó
                \Yii::error("Error addLink: El archivo original no existe en $target", 'storage');
                return false;
            }
            return @copy($target, $link);
        }

        // Lógica original para LINUX
        if (is_link($link)) {
            return realpath(readlink($link)) === realpath($target);
        }

        return @symlink($target, $link);
    }

    public function deleteLink($filePath, $fileName): bool
    {
        $fullPath = $this->getFileFullPath($filePath, $fileName);
        if (is_link($fullPath) || file_exists($fullPath)) {
            return @unlink($fullPath);
        } else {
            return true;
        }
    }

    public function createDirectory(string $path): bool
    {
        $fullPath = $this->getFullPath($path);

        if (!file_exists($fullPath) && !FileHelper::createDirectory($fullPath, 0775, true)) {
            return false;
        }

        return true;
    }

    public function getFilesInDirectory(string $dirPath): iterable
    {
        $fullPath = $this->getFullPath($dirPath);

        if (!is_dir($fullPath)) {
            return [];
        }

        return $this->getFilesInDirectoryInternal($fullPath, '');
    }

    private function getFilesInDirectoryInternal($fullLocalPath, $relativePath): iterable
    {
        $dir = @opendir($fullLocalPath);
        if (!$dir) return;
        
        while ($current = readdir($dir)) {
            if ($current != "." && $current != "..") {
                $fullCurrentPath = $fullLocalPath . DIRECTORY_SEPARATOR . $current;
                $currentRelativePath = $relativePath . $current;
                if (is_dir($fullCurrentPath)) {
                    yield from $this->getFilesInDirectoryInternal($fullCurrentPath, $currentRelativePath . '/');
                } else {
                    yield [
                        'path' => $currentRelativePath,
                        'content' => file_get_contents($fullCurrentPath)
                    ];
                }
            }
        }
        closedir($dir);
    }

    public function anyExists(): bool
    {
        if (!is_dir($this->basePath)) {
            return false;
        }

        $handle = opendir($this->basePath);
        while (false !== ($entry = readdir($handle))) {
            if ($entry != "." && $entry != "..") {
                closedir($handle);
                return true;
            }
        }
        closedir($handle);
        return false;
    }

    private function getFileFullPath($filePath, $fileName)
    {
        $path = rtrim($this->basePath, '/\\') . DIRECTORY_SEPARATOR . ltrim($filePath, '/\\') . DIRECTORY_SEPARATOR . $fileName;
        return str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
    }

    private function getFullPath($path)
    {
        $path = rtrim($this->basePath, '/\\') . DIRECTORY_SEPARATOR . ltrim($path, '/\\');
        return str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
    }
}
