<?php
require_once 'conexion.php';

$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';
$valor = isset($_GET['valor']) ? trim($_GET['valor']) : '';

if ($tipo && $valor) {
    $campo = ($tipo === 'marca') ? 'marca' : 'nombre_pieza';
    $sql = "SELECT DISTINCT $campo FROM ventas WHERE $campo LIKE :valor LIMIT 5";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':valor', "%$valor%", PDO::PARAM_STR);
        $stmt->execute();

    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($resultados as $resultado) {
        $valor = htmlspecialchars($resultado[$campo]);
        echo "<div class='sugerencia' onclick=\"seleccionarValor(document.getElementById('$tipo'), '$valor', '$tipo')\">$valor</div>";
    }
}
?>

