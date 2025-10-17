<?php
require_once 'conexion.php';

$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : '';
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : '';
$marca = isset($_GET['marca']) ? trim($_GET['marca']) : '';
$nombre_pieza = isset($_GET['nombre_pieza']) ? trim($_GET['nombre_pieza']) : '';

$resultados = [];
if ($fecha_inicio && $fecha_fin) {
    // Aseguramos que las fechas tengan el formato correcto (sin hora)
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio)); 
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    $sql = "SELECT * FROM ventas WHERE DATE(fecha) BETWEEN :fecha_inicio AND :fecha_fin";

    if ($marca) {
        $sql .= " AND marca LIKE :marca";
    }
    if ($nombre_pieza) {
        $sql .= " AND nombre_pieza LIKE :nombre_pieza";
    }

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':fecha_inicio', $fecha_inicio);
    $stmt->bindParam(':fecha_fin', $fecha_fin);

    if ($marca) {
        $stmt->bindValue(':marca', "%$marca%", PDO::PARAM_STR);
    }
    if ($nombre_pieza) {
        $stmt->bindValue(':nombre_pieza', "%$nombre_pieza%", PDO::PARAM_STR);
    }

    try {
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error en la consulta: " . $e->getMessage();
    }
}

// Función para devolver una venta
if (isset($_GET['devolver']) && isset($_GET['id_venta'])) {
    $id_venta = $_GET['id_venta'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM ventas WHERE id_venta = :id_venta");
        $stmt->execute([':id_venta' => $id_venta]);
        $venta = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($venta) {
            $stmt_update = $pdo->prepare("UPDATE piezas SET existencia = existencia + :cantidad WHERE cod_pieza = :cod_pieza");
            $stmt_update->execute([
                ':cantidad' => $venta['cantidad'],
                ':cod_pieza' => $venta['cod_pieza']
            ]);

            $stmt_delete = $pdo->prepare("DELETE FROM ventas WHERE id_venta = :id_venta");
            $stmt_delete->execute([':id_venta' => $id_venta]);

            header("Location: " . $_SERVER['PHP_SELF'] . "?fecha_inicio=" . $fecha_inicio . "&fecha_fin=" . $fecha_fin . "&marca=" . $marca . "&nombre_pieza=" . $nombre_pieza);
            exit();
        }
    } catch (PDOException $e) {
        echo "Error al procesar la devolución: " . $e->getMessage();
    }
}

// Función para generar el archivo CSV
if (isset($_GET['descargar_csv']) && !empty($resultados)) {
    $filename = "ventas_".$fecha_inicio."_a_".$fecha_fin.".csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Fecha Venta', 'Nombre de la Pieza', 'Código', 'Marca', 'Cantidad', 'Precio de Venta', 'Descuento']);
    foreach ($resultados as $venta) {
        fputcsv($output, [
            $venta['fecha'],
            $venta['nombre_pieza'],
            $venta['cod_pieza'],
            $venta['marca'],
            $venta['cantidad'],
            $venta['precio_venta'],
            $venta['descuento']
        ]);
    }
    fclose($output);
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar Ventas</title>
    <style>
        .sugerencia {
            background-color: white;
            border: 1px solid #ccc;
            padding: 5px;
            cursor: pointer;
            max-width: 200px;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .sugerencias-lista {
            position: absolute;
            background-color: white;
            border: 1px solid #ccc;
            max-width: 300px;
            z-index: 1000;
        }

        .formulario-contenedor {
            position: relative;
        }
    </style>
    <script>
        function buscarDatos(input, tipo) {
            const xhr = new XMLHttpRequest();
            const valor = input.value;

            if (valor.length < 1) {
                document.getElementById(`sugerencias_${tipo}`).innerHTML = "";
                return;
            }

            xhr.open("GET", `buscar_dato_venta.php?tipo=${tipo}&valor=${valor}`, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    document.getElementById(`sugerencias_${tipo}`).innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }

        function seleccionarValor(input, valor, tipo) {
            input.value = valor;
            document.getElementById(`sugerencias_${tipo}`).innerHTML = "";
        }
    </script>
</head>
<body>
<a class="back-link" href="otros.php">&#8592; Regresar</a>
<h2>Consultar Ventas</h2>
<form method="GET" action="ver_ventas.php">
    <label for="fecha_inicio">Fecha Inicio:</label>
    <input type="date" name="fecha_inicio" value="<?= htmlspecialchars($fecha_inicio ?? '') ?>" required>

    <label for="fecha_fin">Fecha Fin:</label>
    <input type="date" name="fecha_fin" value="<?= htmlspecialchars($fecha_fin ?? '') ?>" required>

    <div class="formulario-contenedor">
        <label for="marca">Marca:</label>
        <input type="text" id="marca" name="marca" value="<?= htmlspecialchars($marca ?? '') ?>" onkeyup="buscarDatos(this, 'marca')" autocomplete="off">
        <div id="sugerencias_marca"></div>
    </div>

    <div class="formulario-contenedor">
        <label for="nombre_pieza">Nombre de la Pieza:</label>
        <input type="text" id="nombre_pieza" name="nombre_pieza" value="<?= htmlspecialchars($nombre_pieza ?? '') ?>" onkeyup="buscarDatos(this, 'nombre_pieza')" autocomplete="off">
        <div id="sugerencias_nombre_pieza"></div>
    </div>

    <button type="submit">Consultar</button>
</form>

<?php if ($resultados): ?>
    <h3>Resultados:</h3>
    <table border="1">
        <tr>
            <th>Fecha Venta</th>
            <th>Nombre de la Pieza</th>
            <th>Código</th>
            <th>Marca</th>
            <th>Cantidad</th>
            <th>Precio de Venta</th>
            <th>Descuento</th>
            <th>Acción</th>
        </tr>
        <?php foreach ($resultados as $fila): ?>
            <tr>
                <td><?= htmlspecialchars($fila['fecha']) ?></td>
                <td><?= htmlspecialchars($fila['nombre_pieza']) ?></td>
                <td><?= htmlspecialchars($fila['cod_pieza']) ?></td>
                <td><?= htmlspecialchars($fila['marca']) ?></td>
                <td><?= htmlspecialchars($fila['cantidad']) ?></td>
                <td><?= htmlspecialchars($fila['precio_venta']) ?></td>
                <td><?= htmlspecialchars($fila['descuento']) ?></td>
                <td><a href="?devolver=true&id_venta=<?= $fila['id_venta'] ?>&fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>&marca=<?= $marca ?>&nombre_pieza=<?= $nombre_pieza ?>"><button>Devolver</button></a></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="?fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>&marca=<?= $marca ?>&nombre_pieza=<?= $nombre_pieza ?>&descargar_csv=true">
        <button>Descargar CSV</button>
    </a>
<?php elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && $fecha_inicio && $fecha_fin): ?>
    <p>No se encontraron resultados para los criterios especificados.</p>
<?php endif; ?>
</body>
</html>
