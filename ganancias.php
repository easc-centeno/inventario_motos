<?php
require 'conexion.php';

error_reporting(E_ALL & ~E_DEPRECATED);

//error_reporting(E_ALL);
//ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fecha_inicio = $_POST['fecha_inicio'] . " 00:00:00";
    $fecha_fin = $_POST['fecha_fin'] . " 23:59:59";

    try {
        // Obtener todas las ventas realizadas en el rango de fechas, incluyendo la cantidad
        $stmt = $pdo->prepare("SELECT nombre_pieza, cod_pieza, precio_venta, precio_compra, descuento, cantidad
                               FROM ventas
                               WHERE fecha BETWEEN ? AND ?");
        $stmt->execute([$fecha_inicio, $fecha_fin]);
        $ventas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Error en la consulta: " . $e->getMessage());
    }
}

if (isset($_POST['descargar_csv'])) {
    // Configurar encabezados para la descarga del archivo CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="reporte_ganancias.csv"');

    // Abrir la salida para escribir el CSV
    $output = fopen('php://output', 'w');

    // Escribir encabezados del archivo CSV
    fputcsv($output, ['Pieza', 'Cod. pieza', 'Precio Venta', 'Precio Compra', 'Descuento', 'Cantidad', 'Ganancia Individual', 'Ganancia Total', '\\']);

    // Inicializar la ganancia total
    $ganancia_total = 0;

    // Escribir los datos de las ventas al archivo CSV
    foreach ($ventas as $venta) {
        // Validar que los valores no sean NULL y asegurarse de que sean números
        $precio_venta = (float)$venta['precio_venta'];
        $precio_compra = (float)$venta['precio_compra'];
        $descuento = (float)$venta['descuento'];
        $cantidad = (int)$venta['cantidad'];

        // Asegurarse de que los valores sean mayores que 0
        if ($precio_venta < 0) $precio_venta = 0;
        if ($precio_compra < 0) $precio_compra = 0;
        if ($descuento < 0) $descuento = 0;
        if ($cantidad < 0) $cantidad = 0;

        // Calcular la ganancia individual
        $ganancia_individual = $precio_venta - $precio_compra - $descuento;

        // Asegurarse de que la ganancia no sea negativa
        if ($ganancia_individual < 0) $ganancia_individual = 0;

        // Calcular la ganancia total por pieza
        $ganancia_total_pieza = $ganancia_individual * $cantidad;

        // Sumar la ganancia total
        $ganancia_total += $ganancia_total_pieza;

        // Escribir la línea del CSV
        fputcsv($output, [
            $venta['nombre_pieza'],
            $venta['cod_pieza'],
            number_format($precio_venta, 2),
            number_format($precio_compra, 2),
            number_format($descuento, 2),
            $cantidad,
            number_format($ganancia_individual, 2),
            number_format($ganancia_total_pieza, 2),
            '\\',
        ]);
    }

    // Escribir la ganancia total en la última línea del CSV
    fputcsv($output, ['', '', '', '', '', 'Ganancia Total', '', number_format($ganancia_total, 2), '\\']);

    // Cerrar el archivo CSV (aunque php://output se cierra automáticamente al final)
    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Ganancias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<a class="back-link" href="otros.php">&#8592; Regresar</a>
    <h2>Reporte de Ganancias</h2>
    <form method="POST" class="mb-4">
        <label for="fecha_inicio">Fecha Inicio:</label>
        <input type="date" name="fecha_inicio" required>
        <label for="fecha_fin">Fecha Fin:</label>
        <input type="date" name="fecha_fin" required>
        <button type="submit" class="btn btn-primary">Generar Reporte</button>
    </form>

    <?php if (isset($ventas)): ?>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Pieza</th>
                    <th>Cod. pieza</th>
                    <th>Precio Venta</th>
                    <th>Precio Compra</th>
                    <th>Descuento</th>
                    <th>Cantidad</th>
                    <th>Ganancia Individual</th>
                    <th>Ganancia Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $ganancia_total = 0; 
                ?>
                <?php foreach ($ventas as $venta): ?>
                    <?php 
                    $precio_venta = (float)$venta['precio_venta'];
                    $precio_compra = (float)$venta['precio_compra'];
                    $descuento = (float)$venta['descuento'];
                    $cantidad = (int)$venta['cantidad'];

                    if ($precio_venta < 0) $precio_venta = 0;
                    if ($precio_compra < 0) $precio_compra = 0;
                    if ($descuento < 0) $descuento = 0;
                    if ($cantidad < 0) $cantidad = 0;

                    $ganancia_individual = $precio_venta - $precio_compra - $descuento;

                    if ($ganancia_individual < 0) $ganancia_individual = 0;

                    $ganancia_total_pieza = $ganancia_individual * $cantidad;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($venta['nombre_pieza']) ?></td>
                        <td><?= htmlspecialchars($venta['cod_pieza']) ?></td>
                        <td>$<?= number_format($precio_venta, 2) ?></td>
                        <td>$<?= number_format($precio_compra, 2) ?></td>
                        <td>$<?= number_format($descuento, 2) ?></td>
                        <td><?= htmlspecialchars($cantidad) ?></td>
                        <td>$<?= number_format($ganancia_individual, 2) ?></td>
                        <td>$<?= number_format($ganancia_total_pieza, 2) ?></td>
                    </tr>
                    <?php $ganancia_total += $ganancia_total_pieza; ?>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="7">Ganancia Total</th>
                    <th>$<?= number_format($ganancia_total, 2) ?></th>
                </tr>
            </tfoot>
        </table>

        <!-- Botón para descargar CSV -->
        <form method="POST">
            <input type="hidden" name="fecha_inicio" value="<?= $_POST['fecha_inicio'] ?>">
            <input type="hidden" name="fecha_fin" value="<?= $_POST['fecha_fin'] ?>">
            <button type="submit" name="descargar_csv" class="btn btn-success">Descargar CSV</button>
        </form>

    <?php endif; ?>
</body>
</html>

