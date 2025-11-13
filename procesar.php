<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cedula = $_POST['cedula'];
    $nombre = $_POST['nombre'];
    $fecha = $_POST['fecha'];

    $productos = [
        ["precio" => $_POST['producto1'], "cantidad" => $_POST['cantidad1']],
        ["precio" => $_POST['producto2'], "cantidad" => $_POST['cantidad2']],
        ["precio" => $_POST['producto3'], "cantidad" => $_POST['cantidad3']]
    ];

    $total = 0;
    foreach ($productos as $p) {
        $total += floatval($p["precio"]) * intval($p["cantidad"]);
    }

    echo "<h1 style='text-align:center; color:#f57c00;'>Resumen de Compra - Dragon Ball Store</h1>";
    echo "<div style='margin:0 auto; width:50%; background:#fff3e0; padding:20px; border-radius:10px;'>";
    echo "<p><strong>Cédula:</strong> $cedula</p>";
    echo "<p><strong>Nombre:</strong> $nombre</p>";
    echo "<p><strong>Fecha:</strong> $fecha</p>";
    echo "<hr>";
    echo "<p><strong>Valor total de la compra:</strong> $" . number_format($total, 2) . "</p>";
    echo "<br><a href='index.html' style='color:#f44336;'>Volver a la tienda</a>";
    echo "</div>";
}
?>
