<?php
require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();

$id = $_GET['id'] ?? '';
$registro = $titulo->getById($id);

if (!$registro) {
    die("El libro no existe.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo->delete($id);
    header("Location: index.php");
    exit;
}

include __DIR__ . '/../../includes/header.php';
?>

<h1>Eliminar libro</h1>
<p class="text-muted">Confirma si deseas eliminar este libro.</p>

<div class="card shadow border-danger">
    <div class="card-body">

        <div class="alert alert-warning">
            ¿Estás segura de que deseas eliminar este libro?
            Esta acción no se puede deshacer.
        </div>

        <h5>Información del libro</h5>

        <p>
            <strong>Código:</strong>
            <?php echo htmlspecialchars($registro['id_titulo']); ?>
        </p>

        <p>
            <strong>Título:</strong>
            <?php echo htmlspecialchars($registro['titulo']); ?>
        </p>

        <p>
            <strong>Tipo:</strong>
            <?php echo htmlspecialchars($registro['tipo']); ?>
        </p>

        <form method="POST">
            <button type="submit" class="btn btn-danger">
                Sí, eliminar libro
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

