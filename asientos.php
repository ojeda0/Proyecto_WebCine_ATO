<?php 
    
    session_start();
    
    $cines = ['cine_alcores', 'los_arcos', 'cine_nervion'];

    try {

        if(empty($_SESSION['usuario']) || 
        empty($_SESSION['contrasenya']) || 
        empty($_SESSION['correo']) || 
        empty($_COOKIE['cine'])) {

            throw new Exception("Debes iniciar sesión y seleccionar un cine antes de elegir asientos.");

        }

        $cine = $_COOKIE['cine'] ?? '';
        setcookie('cine', $cine, time() + 3600);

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
    <title>Asientos cine</title>
</head>
<body>

    <h1>Selección de asiento</h1>
    <p><strong>Usuario: </strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></p>
    <p><strong>Cine elegido: </strong><?php echo htmlspecialchars($cine); ?></p>

    <br>

    <table border="1" cellpadding="5">

        <thead>
            <tr>
                <th colspan="2">Asiento</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td><a href="codigo.php?asiento=1">1</a></td>
                <td><a href="codigo.php?asiento=2">2</a></td>
            </tr>

            <tr>
                <td><a href="codigo.php?asiento=3">3</a></td>
                <td><a href="codigo.php?asiento=4">4</a></td>
            </tr>
        </tbody>

    </table>
</body>
</html>