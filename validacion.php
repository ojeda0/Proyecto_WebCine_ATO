<?php
    session_start();

    $personas = [

        'Antonio' => 'erchulo',
        'Noelia' => 'lguapa',
        'Pepe' => 'elpsao',
        'Sofia' => 'lalista',

    ];

    $cines = ['cine_alcores', 'los_arcos', 'cine_nervion'];

    try {

        if($_SERVER['REQUEST_METHOD'] !== "POST") {

            throw new Exception("No se han recibido datos por el formulario.");

        }

        //sanear datos
        $usuario = trim($_POST['usuario'] ?? '');
        $contrasenya = $_POST['contrasenya'] ?? '';
        $correo = trim($_POST['correo'] ?? '');
        $cine = $_POST['cine'] ?? '';

        //Comprobar que no está nada vacio
        if(empty($usuario) || empty($contrasenya) || empty($correo) || empty($cine)) {

            throw new Exception("Todos los campos son obligatorios.");

        }

        //Comprobar el cine por si acaso cone l array que creamos
        if(!in_array($cine, $cines)) {

            throw new Exception("El cine seleccionado no es válido.");

        }

        //Comprobar usuario y contraseña si está en el array
        if(!isset($personas[$usuario]) || $personas[$usuario] !== $contrasenya) {

            throw new Exception("Usuario o contraseña incorrectos.");

        }

        if(!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

            throw new Exception("Formato de correo electrónico inválido.");

        }

        //regenerar id de sesion tras login
        session_regenerate_id(true);

        //una vez saneado y comprobado guardamos en la sesión y la cookie
        $_SESSION['usuario'] = $usuario;
        $_SESSION['contrasenya'] = $contrasenya;
        $_SESSION['correo'] = $correo;

        setcookie('cine', $cine, time() + 3600);

        header("Location: asientos.php");
        exit;

    }catch(Exception $e) {

        $_SESSION['error'] = $e->getMessage();
        header("Location: inicio.php");
        exit;

    }

?>