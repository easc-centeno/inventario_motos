<?php
require_once 'conexion.php';

$mensaje = '';

try {
    $sql = "SELECT id_moto, CONCAT(marca, ' ', modelo, ' ', ano) AS nombre FROM motos";
    $stmt = $pdo->query($sql);
    $motos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener motos: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['id_pieza']) && !empty($_POST['motos']) && !empty($_POST['ubicaciones'])) {
        $id_pieza = (int) $_POST['id_pieza'];

        try {
            $pdo->beginTransaction();

            foreach ($_POST['motos'] as $index => $id_moto) {
                $ubicacion = trim($_POST['ubicaciones'][$index]);

                $sql = "INSERT INTO piezas_motos (id_pieza, id_moto, ubicacion) VALUES (:id_pieza, :id_moto, :ubicacion)";
                $stmt = $pdo->prepare($sql);
                $stmt->bindParam(':id_pieza', $id_pieza, PDO::PARAM_INT);
                $stmt->bindParam(':id_moto', $id_moto, PDO::PARAM_INT);
                $stmt->bindParam(':ubicacion', $ubicacion, PDO::PARAM_STR);
                $stmt->execute();
            }

            $pdo->commit();
            $mensaje = "Ubicaciones guardadas correctamente.";
        } catch (PDOException $e) {
            $pdo->rollBack();
            $mensaje = "Error al guardar ubicaciones: " . $e->getMessage();
        }
    } else {
        $mensaje = "Por favor, complete todos los campos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Ubicación de Pieza</title>

    <script>
        // Función para obtener sugerencias
        function buscarDatos(input, tipo) {
            const xhr = new XMLHttpRequest();
            const valor = input.value;

            xhr.open("GET", `buscar_datos.php?tipo=${tipo}&valor=${valor}`, true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    const lista = document.getElementById(`sugerencias_${tipo}`);
                    lista.innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }

        // Función para seleccionar un valor de las sugerencias
        function seleccionarValor(input, valor, tipo) {
            input.value = valor;
            document.getElementById(`sugerencias_${tipo}`).innerHTML = "";

            // Si es una pieza, se actualiza el campo oculto con el id_pieza
            if (tipo === 'pieza') {
                const piezaId = valor.split('|')[0]; // Obtén el id_pieza (separado por el "|")
                document.getElementById('id_pieza').value = piezaId;
            }
        }

        // Función para agregar un campo dinámico
        function agregarFila() {
            const contenedor = document.getElementById("contenedor-ubicaciones");
            const fila = document.createElement("div");
            fila.classList.add("fila");

            let selectMoto = document.createElement("select");
            selectMoto.name = "motos[]";
            selectMoto.required = true;
            selectMoto.innerHTML = `<?php
                foreach ($motos as $moto) {
                    echo "<option value='{$moto['id_moto']}'>{$moto['nombre']}</option>";
                }
            ?>`;

            let inputUbicacion = document.createElement("input");
            inputUbicacion.type = "text";
            inputUbicacion.name = "ubicaciones[]";
            inputUbicacion.placeholder = "Ubicación en la moto";
            inputUbicacion.required = true;

            let btnEliminar = document.createElement("button");
            btnEliminar.type = "button";
            btnEliminar.innerText = "Eliminar";
            btnEliminar.onclick = function () {
                fila.remove();
            };

            fila.appendChild(selectMoto);
            fila.appendChild(inputUbicacion);
            fila.appendChild(btnEliminar);
            contenedor.appendChild(fila);
        }
    </script>

    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 20px; }
        h1 { color: #333; }
        form { background: #fff; padding: 20px; border-radius: 5px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input, select, button { padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .fila { display: flex; gap: 10px; margin-bottom: 10px; }
        .fila button { background-color: red; color: white; border: none; cursor: pointer; }
        .fila button:hover { background-color: darkred; }
        .sugerencias div { background: #eee; padding: 5px; cursor: pointer; }
        .sugerencias div:hover { background: #ccc; }
    </style>
</head>
<body>
    <h1>Agregar Ubicación de Pieza</h1>
<a class="back-link" href="editar_pieza.php">&#8592; Regresar</a>
    <?php if ($mensaje): ?>
        <div class="mensaje <?php echo strpos($mensaje, 'Error') !== false ? 'error' : 'exito'; ?>">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

    <form action="agregarubicacion.php" method="POST">
        <label for="pieza">Pieza (nombre o código):</label>
        <input type="text" id="pieza" name="pieza" onkeyup="buscarDatos(this, 'pieza')" autocomplete="off" required>
        <input type="hidden" id="id_pieza" name="id_pieza">
        <div id="sugerencias_pieza" class="sugerencias"></div>

        <label>Ubicaciones en motos:</label>
        <div id="contenedor-ubicaciones"></div>

        <button type="button" onclick="agregarFila()">Agregar otra ubicación</button>
        <button type="submit">Guardar</button>
    </form>
</body>
</html>
