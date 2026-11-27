<?php

    session_start();

    try {

        if(empty($_GET['usuario']) || 
            empty($_GET['cine']) ||
            empty($_GET['asiento'])) {

            throw new Exception("Faltan datos en el QR para validar la entrada.");

        }

        $usuario = trim($_GET['usuario']);
        $cine    = trim($_GET['cine']);
        $asiento = trim($_GET['asiento']);

        $validos = [

            'Antonio' => ['asiento' => '1', 'cine' => 'los_arcos'],
            'Noelia' => ['asiento' => '2', 'cine' => 'cine_alcores'],
            'Pepe' => ['asiento' => '3', 'cine' => 'los_arcos'],
            'Sofia' => ['asiento' => '4', 'cine' => 'cine_nervion']

        ];

        if(!isset($validos[$usuario])) {

            throw new Exception("El usuario no está en la lista de válidos.");

        }

        if($validos[$usuario]['asiento'] !== $asiento || 
            $validos[$usuario]['cine'] !== $cine) {

                throw new Exception("Entrada no válida. El asiento o el cine no coinciden con los válidos.");

        }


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
    <title>Enviar PDF por correo</title>
</head>
<body>
    <h1>Entrada válida</h1>
    <p><strong>Usuario: </strong> <?php echo htmlspecialchars($usuario); ?></p>
    <p><strong>Cine: </strong> <?php echo htmlspecialchars($cine); ?></p>
    <p><strong>Asiento: </strong> <?php echo htmlspecialchars($asiento); ?></p>
</body>
</html>