<?php

require_once __DIR__ . '/../../models/Tienda.php';

$tienda = new Tienda();
$tiendas = $tienda->getAll();

include __DIR__ . '/../../includes/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1>Gestión de tiendas</h1>
        <p class="text-muted">Administra las tiendas registradas.</p>
    </div>

    <a href="crear.php" class="btn btn-primary">
        + Registrar tienda
    </a>

</div>

<div class="card shadow">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-striped table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($tiendas as $registro): ?>

                        <tr>

                            <td><?php echo htmlspecialchars($registro['id_tienda']); ?></td>
                            <td><?php echo htmlspecialchars($registro['nombre_tienda']); ?></td>
                            <td><?php echo htmlspecialchars($registro['direcc_tienda']); ?></td>
                            <td><?php echo htmlspecialchars($registro['ciudad']); ?></td>
                            <td><?php echo htmlspecialchars($registro['estado']); ?></td>
                            <td><?php echo htmlspecialchars($registro['pais']); ?></td>

                            <td>

                                <a href="editar.php?id=<?php echo urlencode($registro['id_tienda']); ?>"
                                   class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <a href="eliminar.php?id=<?php echo urlencode($registro['id_tienda']); ?>"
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

