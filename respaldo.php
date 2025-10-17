<?php
// respaldo.php
require 'conexion.php';

date_default_timezone_set('America/Managua'); // Ajusta tu zona horaria si es diferente

// Función para realizar un respaldo completo o por tabla
function respaldarBaseDeDatos($pdo, $tablas = [], $formato = 'sql') {
    if ($formato == 'sql') {
        // Respaldo SQL
        $nombreArchivo = 'respaldo_' . date('Y-m-d_H-i-s') . '.sql';
        $respaldo = "";

        if (empty($tablas)) {
            // Respaldo completo
            $stmt = $pdo->query('SHOW TABLES');
            $tablas = $stmt->fetchAll(PDO::FETCH_COLUMN);
        }

        foreach ($tablas as $tabla) {
            $respaldo .= "-- Respaldo de la tabla `$tabla`\n\n";

            // Obtener estructura de la tabla
            $stmt = $pdo->query("SHOW CREATE TABLE `$tabla`");
            $fila = $stmt->fetch(PDO::FETCH_ASSOC);
            $respaldo .= $fila['Create Table'] . ";\n\n";

            // Obtener datos de la tabla
            $stmt = $pdo->query("SELECT * FROM `$tabla`");
            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $columnas = array_keys($fila);
                $valores = array_values($fila);

                $columnasEscapadas = array_map(function($col) { return "`$col`"; }, $columnas);
                $valoresEscapados = array_map(function($val) use ($pdo) {
                    return $pdo->quote($val);
                }, $valores);

                $respaldo .= "INSERT INTO `$tabla` (" . implode(', ', $columnasEscapadas) . ") VALUES (" . implode(', ', $valoresEscapados) . ");\n";
            }

            $respaldo .= "\n\n";
        }

        // Forzar descarga del archivo
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        echo $respaldo;
        exit();
    } elseif ($formato == 'csv') {
        // Respaldo CSV
        foreach ($tablas as $tabla) {
            $nombreArchivo = 'respaldo_' . date('Y-m-d_H-i-s') . "_$tabla.csv";

            // Obtener datos de la tabla
            $stmt = $pdo->query("SELECT * FROM `$tabla`");

            // Abrir el archivo CSV para escritura
            $output = fopen('php://output', 'w');

            // Obtener los nombres de las columnas y escribirlos como encabezado
            $columnas = array_keys($stmt->fetch(PDO::FETCH_ASSOC));
            fputcsv($output, $columnas);

            // Escribir los datos de las filas
            $stmt->execute();
            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                fputcsv($output, $fila);
            }

            // Forzar descarga del archivo
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
            fclose($output);
        }
        exit();
    }
}

// Verificar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tablas'])) {
        $tablasSeleccionadas = $_POST['tablas'];
        $formato = isset($_POST['formato']) ? $_POST['formato'] : 'sql';
        respaldarBaseDeDatos($pdo, $tablasSeleccionadas, $formato);
    } else {
        respaldarBaseDeDatos($pdo, [], 'sql'); // Respaldo completo en SQL
    }
}

// Obtener todas las tablas disponibles
$stmt = $pdo->query('SHOW TABLES');
$tablasDisponibles = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Respaldo de Base de Datos</title>
</head>
<body>
<a class="back-link" href="otros.php">&#8592; Regresar</a>
    <h1>Respaldo de Base de Datos</h1>

    <form method="post">
        <label><strong>Selecciona las tablas que deseas respaldar (deja todas sin marcar para un respaldo completo):</strong></label><br>
        <?php foreach ($tablasDisponibles as $tabla): ?>
            <input type="checkbox" name="tablas[]" value="<?= $tabla ?>"> <?= $tabla ?><br>
        <?php endforeach; ?>
        <br>
        <label><strong>Selecciona el formato de respaldo:</strong></label><br>
        <input type="radio" name="formato" value="sql" checked> SQL
        <input type="radio" name="formato" value="csv"> CSV
        <br><br>
        <button type="submit">Generar Respaldo</button>
    </form>
</body>
</html>
