<?php
require_once __DIR__ . '/../conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_tipo = $_POST['id_tipo_producto'];
  $codigo = $_POST['codigo'];
  $titulo = $_POST['titulo'];
  $descripcion = $_POST['descripcion'];
  $entregables = $_POST['entregables'] ?? [];

  $sql = "INSERT INTO producto (id_tipo_producto, codigo, titulo, descripcion)
          VALUES ($id_tipo, '$codigo', '$titulo', '$descripcion')";
  if ($conn->query($sql)) {
    $id_producto = $conn->insert_id;
    foreach ($entregables as $id_ent) {
      $conn->query("INSERT INTO producto_entregable (id_producto, id_entregable, fecha_asociacion) VALUES ($id_producto, $id_ent, CURDATE())");
    }
    header("Location: listar.php");
  } else {
    echo "Error: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nuevo Producto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>Nuevo Producto</h2>
  <form method="POST" class="mt-3">
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Tipo de Producto</label>
        <select name="id_tipo_producto" class="form-select" required>
          <?php
          $tipos = $conn->query("SELECT id, nombre FROM tipo_producto");
          while($t = $tipos->fetch_assoc()):
          ?>
          <option value="<?= $t['id'] ?>"><?= $t['nombre'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Código</label>
        <input type="text" name="codigo" class="form-control" required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Título</label>
      <input type="text" name="titulo" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Descripción</label>
      <textarea name="descripcion" class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Entregables Asociados</label>
      <select multiple name="entregables[]" class="form-select">
        <?php
        $ents = $conn->query("SELECT id, titulo FROM entregable ORDER BY titulo");
        while($e = $ents->fetch_assoc()):
        ?>
        <option value="<?= $e['id'] ?>"><?= $e['titulo'] ?></option>
        <?php endwhile; ?>
      </select>
      <div class="form-text">Usa Ctrl o Shift para seleccionar varios entregables</div>
    </div>

    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="listar.php" class="btn btn-secondary">Volver</a>
  </form>
</div>
</body>
</html>
