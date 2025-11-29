<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;
if (!$id) {
  header("Location: listar.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id_padre = $_POST['id_proyecto_padre'] ?: 'NULL';
  $id_resp = $_POST['id_responsable'];
  $id_tipo = $_POST['id_tipo_proyecto'];
  $codigo = $_POST['codigo'];
  $titulo = $_POST['titulo'];
  $descripcion = $_POST['descripcion'];
  $fecha_inicio = $_POST['fecha_inicio'];
  $fecha_fin = $_POST['fecha_fin_prevista'];

  $sql = "UPDATE proyecto SET 
            id_proyecto_padre = $id_padre,
            id_responsable = $id_resp,
            id_tipo_proyecto = $id_tipo,
            codigo = '$codigo',
            titulo = '$titulo',
            descripcion = '$descripcion',
            fecha_inicio = '$fecha_inicio',
            fecha_fin_prevista = '$fecha_fin'
          WHERE id = $id";

  if ($conn->query($sql)) {
    header("Location: listar.php");
  } else {
    echo "Error al actualizar: " . $conn->error;
  }
}

$sql = "SELECT * FROM proyecto WHERE id = $id";
$result = $conn->query($sql);
$proyecto = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Proyecto</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>Editar Proyecto / Microproyecto</h2>
  <form method="POST" class="mt-3">
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Proyecto Padre (si aplica)</label>
        <select name="id_proyecto_padre" class="form-select">
          <option value="">— Ninguno (Proyecto principal) —</option>
          <?php
          $padres = $conn->query("SELECT id, titulo FROM proyecto WHERE id_proyecto_padre IS NULL AND id <> $id");
          while($p = $padres->fetch_assoc()):
          ?>
          <option value="<?= $p['id'] ?>" <?= $proyecto['id_proyecto_padre'] == $p['id'] ? 'selected' : '' ?>><?= $p['titulo'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Responsable</label>
        <select name="id_responsable" class="form-select" required>
          <?php
          $res = $conn->query("SELECT id, nombre FROM responsable");
          while($r = $res->fetch_assoc()):
          ?>
          <option value="<?= $r['id'] ?>" <?= $proyecto['id_responsable'] == $r['id'] ? 'selected' : '' ?>><?= $r['nombre'] ?></option>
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
          <option value="<?= $t['id'] ?>" <?= $proyecto['id_tipo_proyecto'] == $t['id'] ? 'selected' : '' ?>><?= $t['nombre'] ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label">Código</label>
        <input type="text" name="codigo" class="form-control" value="<?= $proyecto['codigo'] ?>" required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Título</label>
      <input type="text" name="titulo" class="form-control" value="<?= $proyecto['titulo'] ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Descripción</label>
      <textarea name="descripcion" class="form-control" rows="3"><?= $proyecto['descripcion'] ?></textarea>
    </div>
    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Fecha inicio</label>
        <input type="date" name="fecha_inicio" class="form-control" value="<?= $proyecto['fecha_inicio'] ?>">
      </div>
      <div class="col-md-6">
        <label class="form-label">Fecha fin prevista</label>
        <input type="date" name="fecha_fin_prevista" class="form-control" value="<?= $proyecto['fecha_fin_prevista'] ?>">
      </div>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="listar.php" class="btn btn-secondary">Volver</a>
  </form>
</div>
</body>
</html>
