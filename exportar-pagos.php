<?php
session_start();
include 'db.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] != 1) { exit("Acceso denegado"); }

$meses_es = ["01"=>"Enero", "02"=>"Febrero", "03"=>"Marzo", "04"=>"Abril", "05"=>"Mayo", "06"=>"Junio", "07"=>"Julio", "08"=>"Agosto", "09"=>"Septiembre", "10"=>"Octubre", "11"=>"Noviembre", "12"=>"Diciembre"];
$filename = "Reporte_Pagos_" . $meses_es[date('m')] . "_" . date('Y') . ".csv";

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
fputcsv($output, ['Fecha', 'Alumno', 'Concepto', 'Detalle', 'Monto', 'Metodo']);

try {
    // AQUÍ ESTÁ LA CORRECCIÓN: p.concepto (en singular)
    $sql = "SELECT p.fecha_pago, u.nombre, u.apellido, p.concepto, p.mes_pagado, p.monto, p.metodo_pago 
            FROM pagos p 
            JOIN usuarios u ON p.id_usuario = u.id_usuario 
            WHERE MONTH(p.fecha_pago) = MONTH(CURRENT_DATE()) AND YEAR(p.fecha_pago) = YEAR(CURRENT_DATE())
            ORDER BY p.fecha_pago ASC";
    
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, [date('d/m/Y', strtotime($row['fecha_pago'])), $row['nombre'].' '.$row['apellido'], $row['concepto'], $row['mes_pagado'], $row['monto'], $row['metodo_pago']]);
    }
    fclose($output);
    exit;
} catch (PDOException $e) { die("Error: " . $e->getMessage()); }
?>