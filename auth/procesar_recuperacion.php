<?php

require_once '../config/conexion.php';
require_once '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $correo = trim($_POST['correo']);

    $stmt = $conn->prepare("
        SELECT id_usuario, nombre
        FROM usuarios
        WHERE correo = ?
    ");

    $stmt->bind_param("s", $correo);
    $stmt->execute();

    $usuario = $stmt->get_result()->fetch_assoc();

    if (!$usuario) {

        header("Location: recuperar.php?error=1");
        exit;
    }

    $token = bin2hex(random_bytes(32));

    $fechaExpira = date(
        'Y-m-d H:i:s',
        strtotime('+1 hour')
    );

    $stmt = $conn->prepare("
        INSERT INTO password_resets
        (
            usuario_id,
            token,
            fecha_expiracion
        )
        VALUES
        (?, ?, ?)
    ");

    $stmt->bind_param(
        "iss",
        $usuario['id_usuario'],
        $token,
        $fechaExpira
    );

    $stmt->execute();

    $link =
    "http://18.216.33.236/DinocoSports/auth/reset_password.php?token=".$token;

    try {

        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'joanband1975@gmail.com';
        $mail->Password = 'zhon ampz psoe uaym';

        $mail->SMTPSecure =
            PHPMailer::ENCRYPTION_STARTTLS;

        $mail->Port = 587;

        $mail->CharSet = 'UTF-8';

        $mail->setFrom(
            'joanband1975@gmail.com',
            'Motos'
        );

        $mail->addAddress($correo);

        $mail->isHTML(true);

        $mail->Subject =
            'Recuperación de contraseña';

        $mail->Body = "
        <h2>Recuperar contraseña</h2>

        <p>Hola {$usuario['nombre']},</p>

        <p>Haz clic en el siguiente enlace para cambiar tu contraseña:</p>

        <p>
            <a href='$link'>
                Restablecer contraseña
            </a>
        </p>

        <p>
            Este enlace expirará en 1 hora.
        </p>
        ";

        $mail->send();

        header("Location: recuperar.php?enviado=1");
        exit;

    } catch (Exception $e) {

        echo "Error al enviar correo: " .
             $mail->ErrorInfo;
    }
}