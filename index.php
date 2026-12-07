<?php
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$tienda = new Tienda();
$titulo = new Titulo();

$totalTiendas = count($tienda->getAll());
$totalLibros = count($titulo->getAll());

include __DIR__ . '/includes/header.php';
?>

<div class="p-4 mb-4 bg-white rounded shadow-sm">
    <h1>Panel de administración</h1>
    <p class="text-muted mb-0">
        Bienvenida a BookManager, tu sistema de gestión de librería.
    </p>
</div>

<div class="row g-4">

    <div class="col-md-6">
        <div class="card text-white bg-primary shadow">
            <div class="card-body">
                <h5 class="card-title">Tiendas registradas</h5>
                <h2 class="display-4">
                    <?php echo $totalTiendas; ?>
                </h2>
                <p>Administra las tiendas del sistema.</p>
                <a href="views/tiendas/index.php" class="btn btn-light">
                    Ver tiendas
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card text-white bg-success shadow">
            <div class="card-body">
                <h5 class="card-title">Libros registrados</h5>
                <h2 class="display-4">
                    <?php echo $totalLibros; ?>
                </h2>
                <p>Administra los libros de la librería.</p>
                <a href="views/titulos/index.php" class="btn btn-light">
                    Ver libros
                </a>
            </div>
        </div>
    </div>

</div>

<div class="card shadow mt-4">
    <div class="card-body">
        <h4>Bienvenida a BookManager</h4>
        <p>
            Desde este panel puedes consultar y administrar
            las tiendas y los libros registrados en la base de datos.
        </p>
        <p class="mb-0">
            Utiliza el menú superior para navegar por el sistema.
        </p>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

