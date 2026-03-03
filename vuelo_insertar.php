<?php
require_once "database_conexion.php";

$origen  = trim($_POST["origen"] ?? "");
$destino = trim($_POST["destino"] ?? "");
$fecha   = $_POST["fecha"] ?? "";
$plazas  = $_POST["plaza_disponibles"] ?? null;
$precio  = $_POST["precio"] ?? null;

if ($origen === "" || $destino === "" || $fecha === "") {
    exit("Error: Por favor complete todos los campos obligatorios.");
}

if (!is_numeric($plazas) || (int)$plazas < 0) {
    exit("Error: plazas inválidas.");
}

if (!is_numeric($precio) || (float)$precio < 0) {
    exit("Error: precio inválido.");
}

$fecha_datetime = $fecha . " 00:00:00";

$sql = "INSERT INTO vuelo (origen, destino, fecha, plaza_disponibles, precio)
        VALUES (:origen, :destino, :fecha, :plazas, :precio)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ":origen"  => $origen,
    ":destino" => $destino,
    ":fecha"   => $fecha_datetime,
    ":plazas"  => (int)$plazas,
    ":precio"  => (float)$precio
]);

header("Location: vuelo_listar.php");
exit;