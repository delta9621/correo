<?php

header('Content-Type: application/json');


ini_set('display_errors', 0);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//  Cargar de librerías
require '../formulario/src/PHPMailer-master/src/Exception.php';
require '../formulario/src/PHPMailer-master/src/PHPMailer.php';
require '../formulario/src/PHPMailer-master/src/SMTP.php';       

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mail = new PHPMailer(true);

    try {
        // --- CONFIGURACIÓN DEL SERVIDOR ---
        $mail->isSMTP();
        $mail->Host       = 'mail.alivioseguro.com.mx'; 
        $mail->SMTPAuth   = true;
        $mail->Username   = 'salvador.cruzvill@alivioseguro.com.mx'; //colocar tu correo electronico
        $mail->Password   = 'f97@nc5MS)-f'; //colocar la contraseña de tu correo
        
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; 
        $mail->Port       = 587; 
        $mail->CharSet    = 'UTF-8';

        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );

        // --- REMITENTE Y DESTINATARIO ---
        $mail->setFrom('salvador.cruzvill@alivioseguro.com.mx', 'Panel Administrador');
        $mail->addAddress('salvador.cruzvill@alivioseguro.com.mx'); 

        // --- CONTENIDO ---
        $mail->isHTML(true);
        $mail->Subject = 'Nuevo registro de paciente: ' . $_POST['nombre'];
        
        $mail->Body = "
            <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee;'>
                <h2 style='color: #2c3e50;'>Nuevo Registro de paciente</h2>
                <p><strong>Nombre:</strong> {$_POST['nombre']}</p>
                <p><strong>Teléfono:</strong> {$_POST['telefono']}</p>
                <p><strong>Correo del remitente:</strong> {$_POST['correo']}</p>
                <p><strong>Observaciones:</strong></p>
                <p style='background: #f4f4f4; padding: 15px;'>" . nl2br($_POST['observaciones']) . "</p>
            </div>
        ";

        $mail->send();
        
        // Respuesta de éxito para SweetAlert
        $response = [
            'status' => 'success',
            'message' => '¡Registro enviado con éxito!'
        ];

    } catch (Exception $e) {
        $response = [
            'status' => 'error',
            'message' => 'Error técnico: ' . $mail->ErrorInfo
        ];
    }
} else {
    $response = [
        'status' => 'error',
        'message' => 'Acceso no autorizado'
    ];
}


echo json_encode($response);