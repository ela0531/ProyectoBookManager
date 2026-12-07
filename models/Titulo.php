<?php

require_once __DIR__ . '/../config/database.php';

class Titulo {

    private $conexion;

    public function __construct() {
        $database = new Database();
        $this->conexion = $database->conectar();
    }

    // Mostrar todos los libros
    public function getAll() {

        $sql = "SELECT t.*, p.nombre_pub
                FROM titulos t
                LEFT JOIN publicadores p
                ON t.id_pub = p.id_pub";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar un libro por su código
    public function getById($id) {

        $sql = "SELECT * FROM titulos
                WHERE id_titulo = ?";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener los publicadores para el formulario
    public function getPublicadores() {

        $sql = "SELECT * FROM publicadores
                ORDER BY nombre_pub";

        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }


    // Registrar un libro
    public function create($datos) {

        $sql = "INSERT INTO titulos
                (id_titulo, titulo, tipo, id_pub, precio, avance,
                 total_ventas, notas, fecha_pub, contrato)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $datos['id_titulo'],
            $datos['titulo'],
            $datos['tipo'],
            $datos['id_pub'],
            $datos['precio'],
            $datos['avance'],
            $datos['total_ventas'],
            $datos['notas'],
            $datos['fecha_pub'],
            $datos['contrato']
        ]);
    }

    // Actualizar un libro
    public function update($id, $datos) {

        $sql = "UPDATE titulos SET
                titulo = ?,
                tipo = ?,
                id_pub = ?,
                precio = ?,
                avance = ?,
                total_ventas = ?,
                notas = ?,
                fecha_pub = ?,
                contrato = ?
                WHERE id_titulo = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $datos['titulo'],
            $datos['tipo'],
            $datos['id_pub'],
            $datos['precio'],
            $datos['avance'],
            $datos['total_ventas'],
            $datos['notas'],
            $datos['fecha_pub'],
            $datos['contrato'],
            $id
        ]);
    }

    // Eliminar un libro
    public function delete($id) {

        $sql = "DELETE FROM titulos
                WHERE id_titulo = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$id]);
    }


}
