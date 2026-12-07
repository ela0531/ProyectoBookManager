<?php
require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();

$id = $_GET['id'] ?? '';

$registro = $tienda->getById($id);

if (!$registro) {
    die("La tienda no existe.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tienda->update($id, $_POST);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $mensaje = "Error al actualizar la tienda.";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<h1>Editar tienda</h1>
<p class="text-muted">Modifica los datos de la tienda seleccionada.</p>

<?php if (!empty($mensaje)): ?>
    <div class="alert alert-danger">
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
<?php endif; ?>

<div class="card shadow">
    <div class="card-body">

        <form method="POST">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">Código de tienda</label>
                    <input type="text" class="form-control"
                           value="<?php echo htmlspecialchars($registro['id_tienda']); ?>"
                           disabled>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre de la tienda</label>
                    <input type="text" name="nombre_tienda"
                           class="form-control" maxlength="40" required
                           value="<?php echo htmlspecialchars($registro['nombre_tienda']); ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda"
                           class="form-control" maxlength="40"
                           value="<?php echo htmlspecialchars($registro['direcc_tienda']); ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad"
                           class="form-control" maxlength="15"
                           value="<?php echo htmlspecialchars($registro['ciudad']); ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado"
                           class="form-control" maxlength="2"
                           value="<?php echo htmlspecialchars($registro['estado']); ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">País</label>
                    <input type="text" name="pais"
                           class="form-control" maxlength="3"
                           value="<?php echo htmlspecialchars($registro['pais']); ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Código postal</label>
                    <input type="text" name="cod_postal"
                           class="form-control" maxlength="5"
                           value="<?php echo htmlspecialchars($registro['cod_postal']); ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Términos</label>
                    <input type="text" name="terminos"
                           class="form-control" maxlength="6"
                           value="<?php echo htmlspecialchars($registro['terminos']); ?>">
                </div>

            </div>

            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>

        </form>

    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

