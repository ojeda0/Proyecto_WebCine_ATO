<?php

    session_start();

    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception as MailException;

    require_once 'PHPMailer/src/Exception.php';
    require_once 'PHPMailer/src/PHPMailer.php';
    require_once 'PHPMailer/src/SMTP.php';

    try {

        if(empty($_SESSION['usuario']) || 
            empty($_SESSION['contrasenya']) || 
            empty($_SESSION['correo']) || 
            empty($_COOKIE['cine']) ||
            empty($_SESSION['asiento'])) {

            throw new Exception("Faltan datos para enviar el correo.");

        }

        $usuario = $_SESSION['usuario'];
        $correo  = $_SESSION['correo'];
        $cine    = $_COOKIE['cine'];
        $asiento = $_SESSION['asiento'];
        $qr      = "qr_entrada.png";

        if(!file_exists($qr)) {

            throw new Exception("No se encuentra el código QR para adjuntarlo.");

        }

        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'abrahamojeda09@gmail.com';
        $mail->Password   = 'ksfp dmpp ptfh birm';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->CharSet    = 'UTF-8';

        // 4. Remitente y destinatario
        $mail->setFrom('abrahamojeda09@gmail.com', 'Cine');
        $mail->addAddress($correo, $usuario);

        // 5. Adjuntar la imagen del QR
        $mail->addAttachment($qr, 'qr_entrada.png');

        // 6. Cuerpo del mensaje
        $mail->isHTML(true);
        $mail->Subject = 'Tu entrada de cine';
        $mail->Body    = "
            <h1>Entrada de Cine</h1>
            <p><strong>Nombre:</strong> " . htmlspecialchars($usuario) . "</p>
            <p><strong>Cine:</strong> " . htmlspecialchars($cine) . "</p>
            <p><strong>Asiento:</strong> " . htmlspecialchars($asiento) . "</p>
            <p>Te adjuntamos el código QR de tu entrada en este correo.</p>
        ";

        $mail->send();

    }catch(MailException $e) {

        $_SESSION['error'] = "Error al enviar el correo: " . $mail->ErrorInfo;
        header("Location: inicio.php");
        exit;

    }catch(Exception $e) {

        $_SESSION['error'] = $e->getMessage();
        header("Location: inicio.php");
        exit;

    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envío de entrada por correo</title>
</head>
<body>
    <h1>Correo enviado correctamente</h1>
    <p>Se ha enviado la entrada a: <strong><?php echo htmlspecialchars($correo); ?></strong></p>
    <p><strong>Usuario: </strong> <?php echo htmlspecialchars($usuario); ?></p>
    <p><strong>Cine: </strong> <?php echo htmlspecialchars($cine); ?></p>
    <p><strong>Asiento: </strong> <?php echo htmlspecialchars($asiento); ?></p>
    <br>
    <a href="codigo.php?asiento=<?php echo htmlspecialchars($asiento); ?>">Volver a la entrada</a>
</body>
</html>