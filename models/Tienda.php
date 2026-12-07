<?php

require_once __DIR__ . '/../config/database.php';

class Tienda {

    private $conexion;

    public function __construct() {
        $database = new Database();
        $this->conexion = $database->conectar();
    }

    // Mostrar todas las tiendas
    public function getAll() {
        $sql = "SELECT * FROM tiendas";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute();

        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar una tienda por su ID
    public function getById($id) {
        $sql = "SELECT * FROM tiendas WHERE id_tienda = ?";
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute([$id]);

        return $consulta->fetch(PDO::FETCH_ASSOC);
    }


    // Registrar una tienda
    public function create($datos) {
        $sql = "INSERT INTO tiendas
                (id_tienda, nombre_tienda, direcc_tienda, ciudad, estado, pais, cod_postal, terminos)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $datos['id_tienda'],
            $datos['nombre_tienda'],
            $datos['direcc_tienda'],
            $datos['ciudad'],
            $datos['estado'],
            $datos['pais'],
            $datos['cod_postal'],
            $datos['terminos']
        ]);
    }

    // Actualizar una tienda
    public function update($id, $datos) {
        $sql = "UPDATE tiendas SET
                nombre_tienda = ?,
                direcc_tienda = ?,
                ciudad = ?,
                estado = ?,
                pais = ?,
                cod_postal = ?,
                terminos = ?
                WHERE id_tienda = ?";

        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([
            $datos['nombre_tienda'],
            $datos['direcc_tienda'],
            $datos['ciudad'],
            $datos['estado'],
            $datos['pais'],
            $datos['cod_postal'],
            $datos['terminos'],
            $id
        ]);
    }

    // Eliminar una tienda
    public function delete($id) {
        $sql = "DELETE FROM tiendas WHERE id_tienda = ?";
        $consulta = $this->conexion->prepare($sql);

        return $consulta->execute([$id]);
    }


}
