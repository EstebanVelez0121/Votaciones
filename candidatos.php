<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $partido = $_POST['partido'];

    $sql = "INSERT INTO candidatos (nombre, partido, votos) VALUES ('$nombre', '$partido', 0)";
    $conexion->query($sql);
    echo "Candidato registrado";
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $resultado = $conexion->query("SELECT * FROM candidatos WHERE id = $id");
        echo json_encode($resultado->fetch_assoc());
    } else {
        $resultado = $conexion->query("SELECT * FROM candidatos");
        $candidatos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $candidatos[] = $fila;
        }
        echo json_encode($candidatos);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str(file_get_contents("php://input"), $_DELETE);
    $id = $_DELETE['id'];
    $conexion->query("DELETE FROM candidatos WHERE id = $id");
    echo "Candidato eliminado";
}
?>