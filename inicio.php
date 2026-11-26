<?php session_start() ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso a la web de cine</title>
</head>
<body>
    <?php

        if(isset($_SESSION['error'])) {

            echo '<p style="color: red; font-weight: bold;">' . htmlspecialchars($_SESSION['error']) . '</p>';
            unset($_SESSION['error']);
            
        }

    ?>

    <h1>Login web de cine</h1>
    <form action="validacion.php" method="POST">

        <label for="usuario">Usuario:</label>
        <input type="text" name="usuario" id="usuario">
        
        <br><br>

        <label for="contrasenya">Contraseña:</label>
        <input type="password" name="contrasenya" id="contrasenya">

        <br><br>

        <label for="correo">Correo electrónico:</label>
        <input type="email" name="correo" id="correo">

        <br><br>

        <label for="cine">Cine:</label>
        <select name="cine" id="cine">
            <option value="" disabled selected>Selecciona un cine</option>
            <option value="cine_alcores">Cine Los Alcores</option>
            <option value="los_arcos">Cine Los Arcos</option>
            <option value="cine_nervion">Cine Nervión</option>
        </select>

        <br><br><br>

        <button type="submit">Entrar</button>

    </form>
</body>
</html>