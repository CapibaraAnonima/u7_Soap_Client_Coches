<?php
require_once "client.php";

// Por si acaso isset

if (!isset($_GET['marca'])) {
    exit('Marca no especificada');
}

$marcaId = (int)$_GET['marca'];
$marca_str = $_GET['marca_str'];
$modelos = $client->obtenerMarcasModelo($marcaId);

if (!$modelos) {
    echo "<p>No hay modelos para esta marca.</p>";
    return;
}
?>

<div class="modelos">
    <!-- Foreach para cada modelo de cada marca -->
    <?php foreach ($modelos as $fila): ?>
        <figure class="figure">
            <img src="images/<?= strtolower($marca_str) ?>.png" width="100px" style="margin:10px" alt="<?= $marca_str ?>">
            <figcaption><?= htmlspecialchars($fila['modelo']) ?></figcaption>
        </figure>
    <?php endforeach; ?>
</div>
