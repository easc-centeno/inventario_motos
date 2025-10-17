<?php
require_once 'conexion.php';

error_reporting(E_ALL & ~E_DEPRECATED);

$fecha_inicio = isset($_GET['fecha_inicio']) ? $_GET['fecha_inicio'] : '';
$fecha_fin = isset($_GET['fecha_fin']) ? $_GET['fecha_fin'] : '';
$nombre_pieza = isset($_GET['nombre_pieza']) ? $_GET['nombre_pieza'] : '';

$resultados = [];
if ($fecha_inicio && $fecha_fin) {
    $fecha_inicio = date('Y-m-d', strtotime($fecha_inicio)); 
    $fecha_fin = date('Y-m-d', strtotime($fecha_fin));

    $sql = "SELECT * FROM compras WHERE DATE(fecha_compra) BETWEEN :fecha_inicio AND :fecha_fin";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':fecha_inicio', $fecha_inicio);
    $stmt->bindParam(':fecha_fin', $fecha_fin);

    try {
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error en la consulta: " . $e->getMessage();
    }
} elseif ($nombre_pieza) {
    $sql = "SELECT * FROM compras WHERE nombre_pieza LIKE :nombre_pieza";
    $stmt = $pdo->prepare($sql);
    $nombre_pieza = "%$nombre_pieza%";
    $stmt->bindParam(':nombre_pieza', $nombre_pieza);
    
    try {
        $stmt->execute();
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Error en la consulta: " . $e->getMessage();
    }
}

// Función para generar el archivo CSV
if (isset($_GET['descargar_csv'])) {
    $data = json_decode($_GET['resultados_csv'], true);

    $filename = "compras.csv";
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['Fecha Compra', 'Nombre de la Pieza', 'Código Pieza', 'Cantidad', 'Precio Compra', 'Precio Venta']);

    foreach ($data as $compra) {
        fputcsv($output, [
            $compra['fecha_compra'],
            $compra['nombre_pieza'],
            $compra['codigo_pieza'],
            $compra['cantidad'],
            $compra['precio_compra'],
            $compra['precio_venta']
        ]);
    }
    fclose($output);
    exit();
}

// Eliminar un dato y actualizar existencia en la tabla piezas
if (isset($_POST['eliminar_id'])) {
    $id = $_POST['eliminar_id'];

    // 1. Obtener los datos de la pieza que se va a eliminar
    $sql = "SELECT nombre_pieza, codigo_pieza, cantidad FROM compras WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $compra = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si se encuentra la compra
    if ($compra) {
        // 2. Eliminar la pieza de la tabla compras
        $sql = "DELETE FROM compras WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id);
        try {
            $stmt->execute();

            // 3. Actualizar la existencia en la tabla piezas
            $sql_update = "UPDATE piezas SET existencia = existencia - :cantidad 
                           WHERE nombre_pieza = :nombre_pieza AND cod_pieza = :codigo_pieza";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->bindParam(':cantidad', $compra['cantidad']);
            $stmt_update->bindParam(':nombre_pieza', $compra['nombre_pieza']);
            $stmt_update->bindParam(':codigo_pieza', $compra['codigo_pieza']);
            $stmt_update->execute();

            echo json_encode(["status" => "success"]);
        } catch (PDOException $e) {
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Compra no encontrada"]);
    }

    exit();
}

// Eliminar todos los datos dentro de un rango de fechas
if (isset($_POST['eliminar_todos'])) {
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];

    // 1. Eliminar los datos dentro del rango de fechas
    $sql = "DELETE FROM compras WHERE DATE(fecha_compra) BETWEEN :fecha_inicio AND :fecha_fin";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':fecha_inicio', $fecha_inicio);
    $stmt->bindParam(':fecha_fin', $fecha_fin);

    try {
        $stmt->execute();
        echo json_encode(["status" => "success"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }

    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultar Compras</title>
    <style>
        .formulario-contenedor {
            position: relative;
        }
        .oculto {
            display: none;
        }
    </style>
    <script>
        let resultadosCSV = <?= json_encode($resultados); ?>; // Cargar los resultados de la consulta para usarlos al descargar CSV

        function buscarPieza() {
            const nombrePieza = document.getElementById('nombre_pieza').value;

            if (nombrePieza.trim() === '') {
                document.getElementById('resultados_dinamicos').innerHTML = '';
                document.getElementById('tabla_estatica').classList.remove('oculto');
                return;
            }

            document.getElementById('tabla_estatica').classList.add('oculto');

            fetch('ver_dato_compra.php?nombre_pieza=' + nombrePieza)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        document.getElementById('resultados_dinamicos').innerHTML = data.error;
                    } else {
                        resultadosCSV = data;
                        let tabla = `<table border="1">
                                        <tr>
                                            <th>Fecha Compra</th>
                                            <th>Nombre de la Pieza</th>
                                            <th>Código Pieza</th>
                                            <th>Cantidad</th>
                                            <th>Precio Compra</th>
                                            <th>Precio Venta</th>
                                            <th>Acciones</th>
                                        </tr>`;

                        data.forEach(compra => {
                            tabla += `<tr>
                                        <td>${compra.fecha_compra}</td>
                                        <td>${compra.nombre_pieza}</td>
                                        <td>${compra.codigo_pieza}</td>
                                        <td>${compra.cantidad}</td>
                                        <td>${compra.precio_compra}</td>
                                        <td>${compra.precio_venta}</td>
                                        <td><button onclick="eliminarDato(${compra.id})">Eliminar</button></td>
                                      </tr>`;
                        });
                        tabla += '</table>';
                        document.getElementById('resultados_dinamicos').innerHTML = tabla;

                        // Mostrar el botón CSV si hay resultados
                        if (data.length > 0) {
                            document.getElementById('boton_csv').classList.remove('oculto');
                        } else {
                            document.getElementById('boton_csv').classList.add('oculto');
                        }
                    }
                });
        }

        function eliminarDato(id) {
            const formData = new FormData();
            formData.append('eliminar_id', id);

            fetch('ver_compra.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('Dato eliminado y existencia actualizada');
                    // Recargar la tabla de manera sencilla
                    window.location.reload(); // Recarga la página para mostrar los datos actualizados
                } else {
                    alert('Error al eliminar');
                }
            });
        }

        function descargarCSV() {
            const url = `ver_compra.php?descargar_csv=true&resultados_csv=${encodeURIComponent(JSON.stringify(resultadosCSV))}`;
            window.location.href = url;
        }

        function eliminarTodos() {
            const fechaInicio = document.querySelector('input[name="fecha_inicio"]').value;
            const fechaFin = document.querySelector('input[name="fecha_fin"]').value;

            const formData = new FormData();
            formData.append('eliminar_todos', true);
            formData.append('fecha_inicio', fechaInicio);
            formData.append('fecha_fin', fechaFin);

            fetch('ver_compra.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert('Todos los datos fueron eliminados.');
                    window.location.reload();
                } else {
                    alert('Error al eliminar los datos');
                }
            });
        }

        window.onload = function() {
            // Mostrar el botón CSV si ya hay datos cuando se carga la página
            if (<?php echo !empty($resultados) ? 'true' : 'false'; ?>) {
                document.getElementById('boton_csv').classList.remove('oculto');
            }
        };
    </script>
</head>
<body>
<a class="back-link" href="otros.php">&#8592; Regresar</a>
<h2>Consultar Compras</h2>
<form method="GET" action="ver_compra.php">
    <label for="fecha_inicio">Fecha Inicio:</label>
    <input type="date" name="fecha_inicio" value="<?= htmlspecialchars($fecha_inicio ?? '') ?>" required>

    <label for="fecha_fin">Fecha Fin:</label>
    <input type="date" name="fecha_fin" value="<?= htmlspecialchars($fecha_fin ?? '') ?>" required>

    <button type="submit">Consultar</button>
</form>

<label for="nombre_pieza">Buscar por Nombre de Pieza:</label>
<input type="text" id="nombre_pieza" onkeyup="buscarPieza()" placeholder="Escriba el nombre de la pieza">

<div id="resultados_dinamicos"></div>

<div id="tabla_estatica" class="<?= !empty($resultados) ? '' : 'oculto' ?>">
    <?php if ($resultados): ?>
        <h3>Resultados:</h3>
        <table border="1">
            <tr>
                <th>Fecha Compra</th>
                <th>Nombre de la Pieza</th>
                <th>Código Pieza</th>
                <th>Cantidad</th>
                <th>Precio Compra</th>
                <th>Precio Venta</th>
                <th>Acciones</th>
            </tr>
            <?php foreach ($resultados as $compra): ?>
                <tr>
                    <td><?= htmlspecialchars($compra['fecha_compra']) ?></td>
                    <td><?= htmlspecialchars($compra['nombre_pieza']) ?></td>
                    <td><?= htmlspecialchars($compra['codigo_pieza']) ?></td>
                    <td><?= htmlspecialchars($compra['cantidad']) ?></td>
                    <td><?= htmlspecialchars($compra['precio_compra']) ?></td>
                    <td><?= htmlspecialchars($compra['precio_venta']) ?></td>
                    <td><button onclick="eliminarDato(<?= $compra['id'] ?>)">Eliminar</button></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>

<button id="boton_csv" class="oculto" onclick="descargarCSV()">Descargar CSV</button>
<button onclick="eliminarTodos()">Eliminar todos los datos</button>
</body>
</html>
