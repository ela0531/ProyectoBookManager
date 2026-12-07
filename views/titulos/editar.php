<?php
require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();

$id = $_GET['id'] ?? '';
$registro = $titulo->getById($id);
$publicadores = $titulo->getPublicadores();

if (!$registro) {
    die("El libro no existe.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $titulo->update($id, $_POST);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $mensaje = "Error al actualizar el libro.";
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<h1>Editar libro</h1>
<p class="text-muted">Modifica los datos del libro seleccionado.</p>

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
                    <label class="form-label">Código del libro</label>
                    <input type="text" class="form-control"
                           value="<?php echo htmlspecialchars($registro['id_titulo']); ?>"
                           disabled>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Título del libro</label>
                    <input type="text" name="titulo" class="form-control"
                           maxlength="60" required
                           value="<?php echo htmlspecialchars($registro['titulo']); ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" class="form-control"
                           maxlength="15" required
                           value="<?php echo htmlspecialchars($registro['tipo']); ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Publicador</label>
                    <select name="id_pub" class="form-select" required>
                        <?php foreach ($publicadores as $publicador): ?>
                            <option value="<?php echo htmlspecialchars($publicador['id_pub']); ?>"
                                <?php echo $registro['id_pub'] == $publicador['id_pub'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($publicador['nombre_pub']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio" class="form-control"
                           step="0.01" min="0"
                           value="<?php echo htmlspecialchars($registro['precio'] ?? ''); ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Avance</label>
                    <input type="number" name="avance" class="form-control"
                           step="0.01" min="0"
                           value="<?php echo htmlspecialchars($registro['avance'] ?? ''); ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" name="total_ventas" class="form-control"
                           min="0"
                           value="<?php echo htmlspecialchars($registro['total_ventas'] ?? ''); ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de publicación</label>
                    <input type="date" name="fecha_pub" class="form-control"
                           value="<?php echo !empty($registro['fecha_pub']) ? date('Y-m-d', strtotime($registro['fecha_pub'])) : ''; ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select">
                        <option value="1" <?php echo $registro['contrato'] == '1' ? 'selected' : ''; ?>>Sí</option>
                        <option value="0" <?php echo $registro['contrato'] == '0' ? 'selected' : ''; ?>>No</option>
                    </select>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" class="form-control" rows="3"
                              maxlength="255"><?php echo htmlspecialchars($registro['notas'] ?? ''); ?></textarea>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Guardar cambios
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancelar
            </a>
        </form>

    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

