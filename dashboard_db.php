<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login_db.php");
    exit();
}

include 'conexion_db.php';
$id_usuario_actual = $_SESSION['id_user'];

// 1. Crear nuevo contacto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accion']) && $_POST['accion'] == 'crear') {
    $nom_contacto = trim($_POST['nombre']);
    $tel_contacto = trim($_POST['telefono']);
    $mail_contacto = trim($_POST['correo']);
    $ciud_contacto = trim($_POST['ciudad']);
    $fav_contacto = isset($_POST['favorito']) ? 1 : 0;

    if (!empty($nom_contacto) && !empty($tel_contacto)) {
        $insert_c = $conexion->prepare("INSERT INTO contactos (id_usuario, nombre, telefono, correo, ciudad, favorito) VALUES (?, ?, ?, ?, ?, ?)");
        $insert_c->execute([$id_usuario_actual, $nom_contacto, $tel_contacto, $mail_contacto, $ciud_contacto, $fav_contacto]);
        header("Location: dashboard_db.php");
        exit();
    }
}

// 2. Alternar favorito desde la tabla
if (isset($_GET['toggle_fav'])) {
    $id_fav = (int)$_GET['toggle_fav'];
    $upd_fav = $conexion->prepare("UPDATE contactos SET favorito = NOT favorito WHERE id = ? AND id_usuario = ?");
    $upd_fav->execute([$id_fav, $id_usuario_actual]);
    header("Location: dashboard_db.php");
    exit();
}

// 3. Búsqueda, filtro de favoritos y ordenamiento
$busqueda = trim($_GET['buscar'] ?? '');
$solo_favoritos = isset($_GET['solo_favoritos']) && $_GET['solo_favoritos'] == '1';
$orden = $_GET['orden'] ?? 'fecha_desc';

$sql = "SELECT * FROM contactos WHERE id_usuario = ?";
$params = [$id_usuario_actual];

if ($busqueda !== '') {
    $sql .= " AND (nombre LIKE ? OR correo LIKE ? OR ciudad LIKE ?)";
    $like = "%$busqueda%";
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($solo_favoritos) {
    $sql .= " AND favorito = 1";
}

switch ($orden) {
    case 'nombre_asc':
        $sql .= " ORDER BY nombre ASC";
        break;
    case 'nombre_desc':
        $sql .= " ORDER BY nombre DESC";
        break;
    case 'ciudad_asc':
        $sql .= " ORDER BY ciudad ASC, nombre ASC";
        break;
    case 'fecha_asc':
        $sql .= " ORDER BY fecha_creacion ASC";
        break;
    case 'fecha_desc':
    default:
        $sql .= " ORDER BY fecha_creacion DESC";
        break;
}

$consulta_contactos = $conexion->prepare($sql);
$consulta_contactos->execute($params);
$lista_contactos = $consulta_contactos->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Contactos - UTPL</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f7f6; margin: 0; padding: 20px; }
        .contenedor { max-width: 1050px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-top: 5px solid #003366; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        .header h2 { margin: 0; color: #003366; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #e0e0e0; padding: 11px; text-align: left; font-size: 14px; }
        th { background-color: #003366; color: white; }
        tr:nth-child(even) { background-color: #fafafa; }
        .btn { padding: 6px 12px; background: #007bff; color: white; text-decoration: none; border-radius: 4px; font-size: 13px; border: none; cursor: pointer; display: inline-block; }
        .btn-success { background: #28a745; }
        .btn-danger { background: #dc3545; }
        .btn-secondary { background: #6c757d; }
        .form-contacto { background: #f8f9fa; padding: 15px; border-radius: 6px; margin-top: 15px; border: 1px solid #e9ecef; display: grid; grid-template-columns: 1.2fr 1fr 1.2fr 1fr auto auto; gap: 10px; align-items: end; }
        .form-contacto input[type="text"], .form-contacto input[type="email"] { padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%; box-sizing: border-box; }
        .barra-filtros { background: #eef3f8; padding: 14px; border-radius: 6px; margin-top: 20px; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between; }
        .barra-filtros input, .barra-filtros select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; }
        .estrella { text-decoration: none; font-size: 20px; color: #f5b301; }
        .estrella-inactiva { color: #ccc; }
        .badge-fav { background: #fff3cd; color: #856404; padding: 2px 7px; border-radius: 10px; font-size: 12px; border: 1px solid #ffeeba; }
        .logout { color: #dc3545; text-decoration: none; font-weight: bold; }
        @media (max-width: 850px) { .form-contacto { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="contenedor">
    <div class="header">
        <div>
            <h2>Bienvenido, <?= htmlspecialchars($_SESSION['nombre_user']) ?></h2>
            <small>Correo: <?= htmlspecialchars($_SESSION['correo_user']) ?></small>
        </div>
        <div><a href="logout_db.php" class="logout">Cerrar Sesión</a></div>
    </div>

    <h3>Agregar Nuevo Contacto</h3>
    <form action="dashboard_db.php" method="POST" class="form-contacto">
        <input type="hidden" name="accion" value="crear">
        <div><label><small>Nombre *</small></label><input type="text" name="nombre" required></div>
        <div><label><small>Teléfono *</small></label><input type="text" name="telefono" required></div>
        <div><label><small>Correo</small></label><input type="email" name="correo"></div>
        <div><label><small>Ciudad</small></label><input type="text" name="ciudad"></div>
        <div style="padding-bottom: 8px;">
            <label style="cursor:pointer; font-size: 13px;">
                <input type="checkbox" name="favorito" value="1"> ★ Favorito
            </label>
        </div>
        <div><button type="submit" class="btn btn-success" style="height: 35px;">Agregar</button></div>
    </form>

    <form action="dashboard_db.php" method="GET" class="barra-filtros">
        <div style="display:flex; gap:8px; flex-wrap:wrap; flex:1;">
            <input type="text" name="buscar" placeholder="Buscar por nombre, correo o ciudad..." value="<?= htmlspecialchars($busqueda) ?>" style="min-width: 240px; flex:1;">

            <select name="orden">
                <option value="fecha_desc" <?= $orden == 'fecha_desc' ? 'selected' : '' ?>>Ordenar: Más recientes</option>
                <option value="fecha_asc" <?= $orden == 'fecha_asc' ? 'selected' : '' ?>>Ordenar: Más antiguos</option>
                <option value="nombre_asc" <?= $orden == 'nombre_asc' ? 'selected' : '' ?>>Ordenar: Nombre (A - Z)</option>
                <option value="nombre_desc" <?= $orden == 'nombre_desc' ? 'selected' : '' ?>>Ordenar: Nombre (Z - A)</option>
                <option value="ciudad_asc" <?= $orden == 'ciudad_asc' ? 'selected' : '' ?>>Ordenar: Ciudad (A - Z)</option>
            </select>

            <label style="display:flex; align-items:center; gap:5px; font-size:14px; cursor:pointer; background:white; padding:6px 10px; border-radius:4px; border:1px solid #ccc;">
                <input type="checkbox" name="solo_favoritos" value="1" <?= $solo_favoritos ? 'checked' : '' ?>> Solo Favoritos ★
            </label>
        </div>
        <div style="display:flex; gap:6px;">
            <button type="submit" class="btn">Aplicar</button>
            <a href="dashboard_db.php" class="btn btn-secondary">Limpiar</a>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th style="width: 45px; text-align:center;">Fav</th>
                <th>Nombre</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Ciudad</th>
                <th>Registrado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($lista_contactos)): ?>
                <tr><td colspan="7" style="text-align: center; color: #777; padding: 20px;">No se encontraron contactos con los filtros actuales.</td></tr>
            <?php else: ?>
                <?php foreach ($lista_contactos as $c): ?>
                    <tr>
                        <td style="text-align:center;">
                            <a href="dashboard_db.php?toggle_fav=<?= $c['id'] ?>" class="estrella <?= $c['favorito'] ? '' : 'estrella-inactiva' ?>" title="Marcar / Desmarcar favorito">
                                ★
                            </a>
                        </td>
                        <td>
                            <?= htmlspecialchars($c['nombre']) ?>
                            <?php if ($c['favorito']): ?>
                                <span class="badge-fav">Favorito</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($c['telefono']) ?></td>
                        <td><?= htmlspecialchars($c['correo']) ?></td>
                        <td><?= htmlspecialchars($c['ciudad']) ?></td>
                        <td><small><?= date('d/m/Y H:i', strtotime($c['fecha_creacion'])) ?></small></td>
                        <td>
                            <a href="editar_db.php?id=<?= $c['id'] ?>" class="btn">Editar</a>
                            <a href="editar_db.php?eliminar=<?= $c['id'] ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar este contacto?');">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>