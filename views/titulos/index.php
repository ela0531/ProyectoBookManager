<?php
require_once __DIR__ . '/../../models/Titulo.php';

$titulo = new Titulo();
$libros = $titulo->getAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Gestión de libros</h1>
        <p class="text-muted">Administra los libros registrados.</p>
    </div>

    <a href="crear.php" class="btn btn-primary">
        + Registrar libro
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">

            <table class="table table-striped table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Título</th>
                        <th>Tipo</th>
                        <th>Publicador</th>
                        <th>Precio</th>
                        <th>Fecha de publicación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($libros as $libro): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($libro['id_titulo']); ?></td>
                            <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                            <td><?php echo htmlspecialchars($libro['tipo']); ?></td>
                            <td><?php echo htmlspecialchars($libro['nombre_pub'] ?? 'Sin publicador'); ?></td>

                            <td>
                                <?php
                                echo $libro['precio'] !== null
                                    ? number_format((float)$libro['precio'], 2)
                                    : 'No disponible';
                                ?>
                            </td>

                            <td>
                                <?php
                                echo !empty($libro['fecha_pub'])
                                    ? date('d/m/Y', strtotime($libro['fecha_pub']))
                                    : 'No disponible';
                                ?>
                            </td>

                            <td>
                                <a href="editar.php?id=<?php echo urlencode($libro['id_titulo']); ?>"
                                   class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="eliminar.php?id=<?php echo urlencode($libro['id_titulo']); ?>"
                                   class="btn btn-danger btn-sm">
                                    Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>

        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

