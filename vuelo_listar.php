<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Listado de vuelos disponibles</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
  <div class="card">
    <h2>Vuelos registrados</h2>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Origen</th>
          <th>Destino</th>
          <th>Fecha</th>
          <th>Plazas</th>
          <th>Precio</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($vuelos as $v): ?>
        <tr>
          <td><?= htmlspecialchars($v["idVUELO"]) ?></td>
          <td><?= htmlspecialchars($v["origen"]) ?></td>
          <td><?= htmlspecialchars($v["destino"]) ?></td>
          <td><?= htmlspecialchars($v["fecha"]) ?></td>
          <td><?= htmlspecialchars($v["plaza_disponibles"]) ?></td>
          <td><?= htmlspecialchars($v["precio"]) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</div>

</body>
</html>