<?php

    session_start();
    require_once 'fpdf/fpdf.php';

    try {

        if(empty($_SESSION['usuario']) || 
            empty($_SESSION['contrasenya']) || 
            empty($_SESSION['correo']) || 
            empty($_COOKIE['cine']) ||
            empty($_SESSION['asiento'])) {

            throw new Exception("Faltan datos para generar el PDF.");

        }

        $usuario = $_SESSION['usuario'];
        $asiento = $_SESSION['asiento'];
        $cine = $_COOKIE['cine'];
        $qr = "qr_entrada.png";

        if(!file_exists($qr)) {

            throw new Exception("No se ecuentra el QR.");

        }

        // crear el PDF
        $pdf = new FPDF();
        $pdf->AddPage();

        // titul pdf
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, mb_convert_encoding('Entrada de Cine', 'ISO-8859-1', 'UTF-8'), 0, 1, 'C');
        $pdf->Ln(10);

        // Datos de entrada
        $pdf->SetFont('Arial', '', 12);
        $pdf->Cell(0, 10, mb_convert_encoding('Usuario: ' . $usuario, 'ISO-8859-1', 'UTF-8'), 0, 1);
        $pdf->Cell(0, 10, mb_convert_encoding('Cine: ' . $cine, 'ISO-8859-1', 'UTF-8'), 0, 1);
        $pdf->Cell(0, 10, mb_convert_encoding('Asiento: ' . $asiento, 'ISO-8859-1', 'UTF-8'), 0, 1);
        $pdf->Ln(10);

        // imagen del qr
        $pdf->Image($qr, 10, 70, 50, 50);

        // Mostrar el PDF en el navegador o forzar descarga
        $pdf->Output('I', 'entrada_cine.pdf');
        exit;

    }catch(Exception $e) {

        $_SESSION['error'] = $e->getMessage();
        header("Location: inicio.php");
        exit;

    }


?>