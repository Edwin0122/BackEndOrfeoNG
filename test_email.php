<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/vendor/yiisoft/yii2/Yii.php';

$config = require __DIR__ . '/console/config/main.php';
$app = new yii\console\Application($config);

// Definir aliases
Yii::setAlias('@common', __DIR__ . '/common');
Yii::setAlias('@frontend', __DIR__ . '/frontend');
Yii::setAlias('@backend', __DIR__ . '/backend');
Yii::setAlias('@api', __DIR__ . '/api');
Yii::setAlias('@console', __DIR__ . '/console');

use api\components\correo\HelperCorreo;

// Correo de prueba
$email = 'ed.alex.nq@gmail.com'; // Cambia por un correo real para probar
$result = HelperCorreo::sendEmail(
    $email,
    'Prueba de envío',
    'Este es un correo de prueba desde el sistema.',
    'test-html', // Asegúrate de que exista esta vista en common/mail
    [], // Adjuntos si es necesario
    null, // Link
    'Asunto de Prueba'
);

if ($result) {
    echo "Correo enviado exitosamente.\n";
} else {
    echo "Error al enviar el correo.\n";
}

$app->end();
?>