<?php
$data = json_decode(file_get_contents("data.json"), true);

$nuevo = [
    "nombre" => $_POST['nombre'],
    "carrera" => $_POST['carrera']
];

$data[] = $nuevo;

file_put_contents("data.json", json_encode($data, JSON_PRETTY_PRINT));

header("Location: index.php");
?>