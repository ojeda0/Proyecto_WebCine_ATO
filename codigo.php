<?php

    session_start();
    require_once 'phpqrcode/qrlib.php';

    $asientos = ['1', '2', '3', '4'];

    try {

        if(empty($_SESSION['usuario']) || 
            empty($_SESSION['contrasenya']) || 
            empty($_SESSION['correo']) || 
            empty($_COOKIE['cine'])) {

                throw new Exception("Sesión expirada o datos vacíos.");

        }

        $asiento = $_GET['asiento'] ?? '';

        if(!in_array($asiento, $asientos)) {

            throw new Exception("El asiento seleccionado no es válido.");

        }

        $usuario = $_SESSION['usuario'];
        $cine = $_COOKIE['cine'];

        setcookie('cine', $cine, time() + 3600);

        $_SESSION['asiento'] = $asiento;

        $url = "http://localhost/Proyecto_WebCine_ATO/entrada.php?usuario=" . urlencode($usuario)
            . "&asiento=" . urlencode($asiento)
            . "&cine=" . urlencode($cine);

        $qr = "qr_entrada.png";
        QRcode::png($url, $qr, QR_ECLEVEL_L, 6);


    }catch(Exception $e) {

        $_SESSION['error'] = $e->getMessage();
        header("Location: inicio.php");
        exit;

    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR</title>
</head>
<body>
    <h1>Entrada de cine con QR</h1>
    <p><strong>Usuario: </strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></p>
    <p><strong>Cine elegido: </strong><?php echo htmlspecialchars($cine); ?></p>
    <p><strong>Asiento: </strong><?php echo htmlspecialchars($asiento); ?></p>

    <img src="<?php echo htmlspecialchars($qr); ?>" alt="Código QR de la entrada">

    <br><br>

    <a href="codigopdf.php">Entrada en PDF</a>

    <br><br>

    <a href="codigocorreo.php">Enviar entrada por correo</a>
</body>
</html>