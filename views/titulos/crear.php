<?php
require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();
$publicadores = $titulo->getPublicadores();
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $titulo->create($_POST);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $mensaje = "Error al registrar el libro. Verifica que el código no esté repetido.";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<h1>Registrar nuevo libro</h1>
<p class="text-muted">Completa los datos del libro.</p>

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
                    <label class="form-label">Código del libro</label>
                    <input type="text" name="id_titulo" class="form-control"
                           maxlength="6" required placeholder="Ej. BK1001">
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Título del libro</label>
                    <input type="text" name="titulo" class="form-control"
                           maxlength="60" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" class="form-control"
                           maxlength="15" required placeholder="Ej. novela">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Publicador</label>
                    <select name="id_pub" class="form-select" required>
                        <option value="">Selecciona un publicador</option>
                        <?php foreach ($publicadores as $publicador): ?>
                            <option value="<?php echo htmlspecialchars($publicador['id_pub']); ?>">
                                <?php echo htmlspecialchars($publicador['nombre_pub']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio" class="form-control"
                           step="0.01" min="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Avance</label>
                    <input type="number" name="avance" class="form-control"
                           step="0.01" min="0">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" name="total_ventas" class="form-control"
                           min="0">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de publicación</label>
                    <input type="date" name="fecha_pub" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select">
                        <option value="1">Sí</option>
                        <option value="0">No</option>
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control" rows="3"
                              maxlength="255"></textarea>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Guardar libro
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

