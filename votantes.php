<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];

    $sql = "INSERT INTO votantes (nombre, correo, ha_votado) VALUES ('$nombre', '$correo', 0)";
    $conexion->query($sql);
    echo "Votante registrado";
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $resultado = $conexion->query("SELECT * FROM votantes WHERE id = $id");
        echo json_encode($resultado->fetch_assoc());
    } else {
        $resultado = $conexion->query("SELECT * FROM votantes");
        $votantes = [];
        while ($fila = $resultado->fetch_assoc()) {
            $votantes[] = $fila;
        }
        echo json_encode($votantes);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str(file_get_contents("php://input"), $_DELETE);
    $id = $_DELETE['id'];
    $conexion->query("DELETE FROM votantes WHERE id = $id");
    echo "Votante eliminado";
}
?>