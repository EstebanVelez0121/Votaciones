<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_votante = $_POST['id_votante'];
    $id_candidato = $_POST['id_candidato'];

    $verificar = $conexion->query("SELECT ha_votado FROM votantes WHERE id = $id_votante")->fetch_assoc();
    if ($verificar['ha_votado']) {
        echo "Este votante ya ha votado";
        exit;
    }

    $conexion->query("INSERT INTO votos (id_votante, id_candidato) VALUES ($id_votante, $id_candidato)");
    $conexion->query("UPDATE votantes SET ha_votado = 1 WHERE id = $id_votante");
    $conexion->query("UPDATE candidatos SET votos = votos + 1 WHERE id = $id_candidato");

    echo "Voto registrado";
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (isset($_GET['estadisticas'])) {
        $resultado = $conexion->query("SELECT nombre, votos FROM candidatos");
        $total = $conexion->query("SELECT COUNT(*) AS total FROM votos")->fetch_assoc()['total'];
        $votantes = $conexion->query("SELECT COUNT(*) AS votantes FROM votantes WHERE ha_votado = 1")->fetch_assoc()['votantes'];

        $estadisticas = [];
        while ($fila = $resultado->fetch_assoc()) {
            $porcentaje = $total > 0 ? round(($fila['votos'] / $total) * 100, 2) : 0;
            $estadisticas[] = [
                'candidato' => $fila['nombre'],
                'votos' => $fila['votos'],
                'porcentaje' => $porcentaje . '%'
            ];
        }

        echo json_encode([
            'estadisticas' => $estadisticas,
            'votantes_que_votaron' => $votantes
        ]);
    } else {
        $resultado = $conexion->query("SELECT * FROM votos");
        $votos = [];
        while ($fila = $resultado->fetch_assoc()) {
            $votos[] = $fila;
        }
        echo json_encode($votos);
    }
}
?>