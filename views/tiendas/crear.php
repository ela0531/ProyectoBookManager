<?php
require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tienda->create($_POST);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $mensaje = "Error al registrar la tienda. Verifica que el código no esté repetido.";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<h1>Registrar nueva tienda</h1>
<p class="text-muted">Completa los datos de la tienda.</p>

<?php if ($mensaje): ?>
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
                    <input type="text" name="id_tienda" class="form-control" maxlength="4" required>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre de la tienda</label>
                    <input type="text" name="nombre_tienda" class="form-control" maxlength="40" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda" class="form-control" maxlength="40">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" class="form-control" maxlength="15">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" class="form-control" maxlength="2">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">País</label>
                    <input type="text" name="pais" class="form-control" maxlength="3">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Código postal</label>
                    <input type="text" name="cod_postal" class="form-control" maxlength="5">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Términos</label>
                    <input type="text" name="terminos" class="form-control" maxlength="6">
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Guardar tienda</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>

        </form>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

