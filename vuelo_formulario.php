<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registrar vuelo</title>
  <link rel="stylesheet" href="style.css">
  <script src="validaciones.js" defer></script>
</head>
<body>
    <div class="container">
  <div class="card">
    <h2>Registro  de vuelo</h2>

    <form action="vuelo_insertar.php" method="post" onsubmit="return validarVuelo()">
      <label>Origen</label>
      <input id="origen" name="origen" type="text" maxlength="60" required>

      <label>Destino</label>
      <input id="destino" name="destino" type="text" maxlength="60" required>

      <label>Fecha</label>
      <input id="fecha" name="fecha" type="date" required>

      <label>Plazas disponibles</label>
      <input id="plazas" name="plaza_disponibles" type="number" min="0" step="1" required>

      <label>Precio</label>
      <input id="precio" name="precio" type="number" min="0" step="0.01" required>

      <button type="submit">Guardar registro de vuelo</button>
    </form>

    <p><a href="vuelo_listar.php">Ver vuelos registrados</a></p>
  </div>
</div>

</body>
</html>