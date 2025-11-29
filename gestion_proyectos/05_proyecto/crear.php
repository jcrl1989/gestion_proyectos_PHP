<?php
include("../conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_padre = $_POST['id_proyecto_padre'] ?: 'NULL';
  $id_resp = $_POST['id_responsable'];
  $id_tipo = $_POST['id_tipo_proyecto'];
  $codigo = $_POST['codigo'];
  $titulo = $_POST['titulo'];
  $descripcion = $_POST['descripcion'];
  $fecha_inicio = $_POST['fecha_inicio'];
  $fecha_fin = $_POST['fecha_fin_prevista'];

  $sql = "INSERT INTO proyecto (id_proyecto_padre, id_responsable, id_tipo_proyecto, codigo, titulo, descripcion, fecha_inicio, fecha_fin_prevista)
          VALUES ($id_padre, $id_resp, $id_tipo, '$codigo', '$titulo', '$descripcion', '$fecha_inicio', '$fecha_fin')";
  if ($conn->query($sql)) {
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
  <title>Nuevo Proyecto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>Nuevo Proyecto o Microproyecto</h2>
  <form method="POST" class="mt-3">
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Proyecto Padre (si aplica)</label>
        <select name="id_proyecto_padre" class="form-select">
          <option value="">— Ninguno (Proyecto principal) —</option>
          <?php
          $padres = $conn->query("SELECT id, titulo FROM proyecto WHERE id_proyecto_padre IS NULL");
          while($p = $padres->fetch_assoc()):
          ?>
          <option value="<?= $p['id'] ?>"><?= $p['titulo'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Responsable</label>
        <select name="id_responsable" class="form-select" required>
          <option value="">Seleccionar...</option>
          <?php
          $res = $conn->query("SELECT id, nombre FROM responsable");
          while($r = $res->fetch_assoc()):
          ?>
          <option value="<?= $r['id'] ?>"><?= $r['nombre'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Tipo de Proyecto</label>
        <select name="id_tipo_proyecto" class="form-select" required>
          <?php
          $tipos = $conn->query("SELECT id, nombre FROM tipo_proyecto");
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
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Fecha inicio</label>
        <input type="date" name="fecha_inicio" class="form-control">
      </div>
      <div class="col-md-6">
        <label class="form-label">Fecha fin prevista</label>
        <input type="date" name="fecha_fin_prevista" class="form-control">
      </div>
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="listar.php" class="btn btn-secondary">Volver</a>
  </form>
</div>
</body>
</html>
