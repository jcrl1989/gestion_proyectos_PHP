<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: listar.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $codigo = $_POST['codigo'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin_prevista = $_POST['fecha_fin_prevista'];
    $fecha_fin = $_POST['fecha_finalizacion'];

    $sql = "UPDATE entregable SET 
                titulo='$titulo',
                descripcion='$descripcion',
                codigo='$codigo',
                fecha_inicio='$fecha_inicio',
                fecha_fin_prevista='$fecha_fin_prevista',
                fecha_finalizacion='$fecha_fin'
            WHERE id=$id";

    if ($conn->query($sql)) {
        // Actualizar productos asociados
        $conn->query("DELETE FROM producto_entregable WHERE id_entregable=$id");
        if (!empty($_POST['productos'])) {
            foreach ($_POST['productos'] as $id_producto) {
                $conn->query("INSERT INTO producto_entregable (id_producto, id_entregable) VALUES ($id_producto, $id)");
            }
        }

        // Actualizar responsables asociados
        $conn->query("DELETE FROM responsable_entregable WHERE id_entregable=$id");
        if (!empty($_POST['responsables'])) {
            foreach ($_POST['responsables'] as $id_responsable) {
                $conn->query("INSERT INTO responsable_entregable (id_responsable, id_entregable) VALUES ($id_responsable, $id)");
            }
        }

        header("Location: listar.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}

// Datos del entregable
$result = $conn->query("SELECT * FROM entregable WHERE id=$id");
$entregable = $result->fetch_assoc();

// Productos y responsables asociados
$productos_sel = $conn->query("SELECT id_producto FROM producto_entregable WHERE id_entregable=$id")->fetch_all(MYSQLI_ASSOC);
$responsables_sel = $conn->query("SELECT id_responsable FROM responsable_entregable WHERE id_entregable=$id")->fetch_all(MYSQLI_ASSOC);

$productos_ids = array_column($productos_sel, 'id_producto');
$responsables_ids = array_column($responsables_sel, 'id_responsable');
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Entregable</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
<h2>Editar Entregable</h2>
<form method="POST" class="mt-3">
    <div class="mb-3">
        <label class="form-label">Código</label>
        <input type="text" name="codigo" class="form-control" value="<?= $entregable['codigo'] ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Título</label>
        <input type="text" name="titulo" class="form-control" value="<?= $entregable['titulo'] ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3"><?= $entregable['descripcion'] ?></textarea>
    </div>
    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Fecha inicio</label>
            <input type="date" name="fecha_inicio" class="form-control" value="<?= $entregable['fecha_inicio'] ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Fecha fin prevista</label>
            <input type="date" name="fecha_fin_prevista" class="form-control" value="<?= $entregable['fecha_fin_prevista'] ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label">Fecha finalización</label>
            <input type="date" name="fecha_finalizacion" class="form-control" value="<?= $entregable['fecha_finalizacion'] ?>">
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">Productos asociados</label>
        <select name="productos[]" class="form-select" multiple>
            <?php
            $productos = $conn->query("SELECT id, nombre FROM producto");
            while ($p = $productos->fetch_assoc()):
            ?>
            <option value="<?= $p['id'] ?>" <?= in_array($p['id'], $productos_ids) ? 'selected' : '' ?>><?= $p['nombre'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Responsables asociados</label>
        <select name="responsables[]" class="form-select" multiple>
            <?php
            $res = $conn->query("SELECT id, nombre FROM responsable");
            while ($r = $res->fetch_assoc()):
            ?>
            <option value="<?= $r['id'] ?>" <?= in_array($r['id'], $responsables_ids) ? 'selected' : '' ?>><?= $r['nombre'] ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="listar.php" class="btn btn-secondary">Volver</a>
</form>
</div>
</body>
</html>
