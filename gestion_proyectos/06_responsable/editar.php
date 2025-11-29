<?php
include("../conexion.php");

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: listar.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $id_tipo = $_POST['id_tipo_responsable'];
    $id_usuario = $_POST['id_usuario'];

    $sql = "UPDATE responsable SET 
            nombre = '$nombre',
            id_tipo_responsable = $id_tipo,
            id_usuario = $id_usuario
            WHERE id = $id";
    if ($conn->query($sql)) {
        header("Location: listar.php");
    } else {
        echo "Error al actualizar: " . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM responsable WHERE id = $id");
$responsable = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Responsable</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2>Editar Responsable</h2>
    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" value="<?= $responsable['nombre'] ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tipo de Responsable</label>
            <select name="id_tipo_responsable" class="form-select" required>
                <?php
                $tipos = $conn->query("SELECT id, titulo FROM tipo_responsable");
                while($t = $tipos->fetch_assoc()):
                ?>
                <option value="<?= $t['id'] ?>" <?= $responsable['id_tipo_responsable']==$t['id']?'selected':'' ?>><?= $t['titulo'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Usuario</label>
            <select name="id_usuario" class="form-select" required>
                <?php
                $usuarios = $conn->query("SELECT id, nombre FROM usuario");
                while($u = $usuarios->fetch_assoc()):
                ?>
                <option value="<?= $u['id'] ?>"><?= $u['email'] ?></option>

                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="listar.php" class="btn btn-secondary">Volver</a>
    </form>
</div>
</body>
</html>
