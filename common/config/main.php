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

return [
    'language' => 'es',
    'timeZone' => 'America/Bogota',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'bootstrap' => ['indiceElectronicoQueue', 'emailQueue'],
    'components' => [
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'i18n' => [
            'translations' => [
                'app' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'basePath' => '@api/messages',
                    //'sourceLanguage' => 'en-US',
                    // 'fileMap' => [
                    //     'app' => 'app.php',
                    //     'app/error' => 'error.php',
                    // ],
                ],
            ],
        ],
        'indiceElectronicoQueue' => [
            'class' => \yii\queue\file\Queue::class,
            'path' => '@api/runtime/indice_electronico_queue',
            'attempts' => 3, // Max number of attempts
        ],
        'emailQueue' => [
            'class' => \yii\queue\file\Queue::class,
            'path' => '@api/runtime/email_queue',
            'attempts' => 5, // Max number of attempts
        ],
    ],
   
];
