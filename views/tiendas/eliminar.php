<?php
require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();

$id = $_GET['id'] ?? '';
$registro = $tienda->getById($id);

if (!$registro) {
    die("La tienda no existe.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tienda->delete($id);
    header("Location: index.php");
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<h1>Eliminar tienda</h1>
<p class="text-muted">Confirma si deseas eliminar esta tienda.</p>

<div class="card shadow border-danger">
    <div class="card-body">

        <div class="alert alert-warning">
            ¿Estás segura de que deseas eliminar esta tienda?
            Esta acción no se puede deshacer.
        </div>

        <h5>Información de la tienda</h5>

        <p>
            <strong>Código:</strong>
            <?php echo htmlspecialchars($registro['id_tienda']); ?>
        </p>

        <p>
            <strong>Nombre:</strong>
            <?php echo htmlspecialchars($registro['nombre_tienda']); ?>
        </p>

        <p>
            <strong>Ciudad:</strong>
            <?php echo htmlspecialchars($registro['ciudad']); ?>
        </p>

        <form method="POST">
            <button type="submit" class="btn btn-danger">
                Sí, eliminar tienda
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

