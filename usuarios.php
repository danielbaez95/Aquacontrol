<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// 1. CONTROL TOTAL: Si no hay sesión iniciada, al login de una
if (!isset($_SESSION['usuario'])) { 
    header("Location: login.php"); 
    exit; 
}

// 2. CONTROL DE ROL: Si no es 'admin', lo rebotamos
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    die("<div style='font-family:sans-serif; text-align:center; margin-top:50px;'>
            <h2>⚠️ Acceso Denegado</h2>
            <p>No tenés permisos de Administrador para ver la gestión de personal.</p>
            <a href='panel.php' style='background:#0d6efd; color:white; padding:10px 20px; text-decoration:none; border-radius:6px; font-weight:bold;'>Volver al Panel</a>
         </div>");
}

include 'conexion.php';

$mensaje = "";
$tipo_mensaje = "";

// ACCIÓN 1: ELIMINAR UN USUARIO REGISTRADO (NUEVA FUNCIÓN)
if (isset($_GET['eliminar'])) {
    $id_eliminar = intval($_GET['eliminar']);
    $usuario_actual = $_SESSION['usuario'];

    // Verificamos quién es para evitar que el admin se borre a sí mismo
    $check_user = $conexion->query("SELECT usuario FROM usuarios WHERE id=$id_eliminar");
    if ($check_user && $check_user->num_rows > 0) {
        $user_datos = $check_user->fetch_assoc();
        
        if ($user_datos['usuario'] === $usuario_actual) {
            $mensaje = "❌ ¡Error! No podés eliminar tu propio usuario administrador en sesión.";
            $tipo_mensaje = "danger";
        } else {
            $borrar = $conexion->query("DELETE FROM usuarios WHERE id=$id_eliminar");
            if ($borrar) {
                $mensaje = "🗑️ El usuario ha sido eliminado correctamente del sistema.";
                $tipo_mensaje = "success";
            } else {
                $mensaje = "❌ Error al intentar eliminar el usuario.";
                $tipo_mensaje = "danger";
            }
        }
    }
}

// ACCIÓN 2: CREAR NUEVO USUARIO
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['crear_usuario'])) {
    $nuevo_usuario = $conexion->real_escape_string(trim($_POST['nuevo_usuario']));
    $password_cruda = trim($_POST['password']);
    $rol_asignar = $_POST['rol'];

    $password_encriptada = password_hash($password_cruda, PASSWORD_BCRYPT);

    $existe = $conexion->query("SELECT id FROM usuarios WHERE usuario='$nuevo_usuario'");
    if ($existe && $existe->num_rows > 0) {
        $mensaje = "❌ El nombre de usuario ya está registrado.";
        $tipo_mensaje = "danger";
    } else {
        $insertar = $conexion->query("INSERT INTO usuarios (usuario, password, rol) VALUES ('$nuevo_usuario', '$password_encriptada', '$rol_asignar')");
        if ($insertar) {
            $mensaje = "✅ Usuario '$nuevo_usuario' creado con éxito como '$rol_asignar'.";
            $tipo_mensaje = "success";
        } else {
            $mensaje = "❌ Error al crear el usuario en la base de datos.";
            $tipo_mensaje = "danger";
        }
    }
}

// ACCIÓN 3: CAMBIAR CONTRASEÑA DE UN USUARIO EXISTENTE
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cambiar_clave'])) {
    $id_usuario_mod = intval($_POST['id_usuario']);
    $nueva_password_cruda = trim($_POST['nueva_password']);
    
    $nueva_password_encriptada = password_hash($nueva_password_cruda, PASSWORD_BCRYPT);
    
    $actualizar = $conexion->query("UPDATE usuarios SET password='$nueva_password_encriptada' WHERE id=$id_usuario_mod");
    if ($actualizar) {
        $mensaje = "✅ Contraseña actualizada correctamente.";
        $tipo_mensaje = "success";
    } else {
        $mensaje = "❌ Error al actualizar la contraseña.";
        $tipo_mensaje = "danger";
    }
}

// 3. OBTENER LISTADO DE USUARIOS ACTUALES
$lista_usuarios = $conexion->query("SELECT id, usuario, rol FROM usuarios ORDER BY usuario ASC");

include "includes/header.php";
include "menu.php";
?>

<div class="contenido">
    <div class="topbar" style="margin-bottom: 25px;">
        <h1>👥 Gestión de Usuarios y Permisos</h1>
    </div>

    <?php if (!empty($mensaje)) { ?>
        <div style="background: <?php echo $tipo_mensaje == 'success' ? '#e6fffa' : '#fff5f5'; ?>; border: 1px solid <?php echo $tipo_mensaje == 'success' ? '#319795' : '#e53e3e'; ?>; padding: 12px; border-radius: 8px; margin-bottom: 20px; color: #333; font-weight: bold;">
            <?php echo $mensaje; ?>
        </div>
    <?php } ?>

    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        
        <div style="flex: 1; min-width: 320px; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); height: fit-content;">
            <h3 style="margin-top: 0; color: #0d6efd; margin-bottom: 20px;">➕ Registrar Nuevo Usuario</h3>
            <form method="POST" action="usuarios.php">
                <input type="hidden" name="crear_usuario" value="1">
                
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Nombre de Usuario:</label>
                    <input type="text" name="nuevo_usuario" required placeholder="Ej: juan.reparto" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Contraseña inicial:</label>
                    <input type="password" name="password" required placeholder="Mínimo 4 caracteres" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px;">
                </div>
                
                <div style="margin-bottom: 25px;">
                    <label style="display:block; font-weight:bold; margin-bottom:5px;">Rol en el Sistema:</label>
                    <select name="rol" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; background: white; font-weight: bold;">
                        <option value="empleado">📦 Empleado (Solo registra entregas/pagos)</option>
                        <option value="admin">👑 Administrador / Dueño (Acceso total)</option>
                    </select>
                </div>
                
                <button type="submit" style="background: #0d6efd; color: white; border: none; padding: 12px; width: 100%; font-weight: bold; border-radius: 6px; cursor: pointer;">💾 Guardar Usuario</button>
            </form>
        </div>

        <div style="flex: 2; min-width: 450px; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
            <h3 style="margin-top: 0; color: #333; margin-bottom: 20px;">📜 Usuarios Registrados</h3>
            
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f8f9fa; border-bottom: 2px solid #edf2f7;">
                        <th style="padding: 12px;">Usuario</th>
                        <th style="padding: 12px;">Rol</th>
                        <th style="padding: 12px; text-align: center;">Cambiar Contraseña</th>
                        <th style="padding: 12px; text-align: center;">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($lista_usuarios) { 
                        while ($user = $lista_usuarios->fetch_assoc()) { ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 12px; font-weight: bold; color: #2d3748;"><?php echo htmlspecialchars($user['usuario']); ?></td>
                                <td style="padding: 12px;">
                                    <span style="background: <?php echo $user['rol'] == 'admin' ? '#feebc8; color: #c05621;' : '#edf2f7; color: #4a5568;'; ?>; padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: bold;">
                                        <?php echo strtoupper($user['rol']); ?>
                                    </span>
                                </td>
                                <td style="padding: 12px;">
                                    <form method="POST" action="usuarios.php" style="display: flex; gap: 8px; justify-content: center;">
                                        <input type="hidden" name="cambiar_clave" value="1">
                                        <input type="hidden" name="id_usuario" value="<?php echo $user['id']; ?>">
                                        <input type="password" name="nueva_password" required placeholder="Nueva" style="padding: 6px 10px; border: 1px solid #ccc; border-radius: 4px; font-size: 13px; width: 90px;">
                                        <button type="submit" style="background: #28a745; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; font-size: 13px; font-weight: bold;">🔄 OK</button>
                                    </form>
                                </td>
                                <td style="padding: 12px; text-align: center;">
                                    <?php if ($user['usuario'] !== $_SESSION['usuario']) { ?>
                                        <a href="usuarios.php?eliminar=<?php echo $user['id']; ?>" onclick="return confirm('⚠️ ¿Seguro que querés eliminar por completo al usuario \'<?php echo $user['usuario']; ?>\'?');" style="background: #dc3545; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: bold; display: inline-block;">
                                            🗑️ Borrar
                                        </a>
                                    <?php } else { ?>
                                        <span style="color: #999; font-size: 12px; font-style: italic;">En sesión</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } 
                    } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php include "includes/footer.php"; ?>