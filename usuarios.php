<?php
require_once 'config.php';

// Verificar sesion
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

$mensaje = '';
$tipo_mensaje = '';

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    if ($accion === 'crear') {
        $nombre = $_POST['nombre'] ?? '';
        $correo = $_POST['correo'] ?? '';
        $contrasena = $_POST['contrasena'] ?? '';
        
        if (!empty($nombre) && !empty($correo) && !empty($contrasena)) {
            $conn = getConnection();
            $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre, correo, contrasena) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $nombre, $correo, $contrasena_hash);
            
            if ($stmt->execute()) {
                $mensaje = 'Usuario creado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al crear usuario';
                $tipo_mensaje = 'error';
            }
            $stmt->close();
            $conn->close();
        }
    } elseif ($accion === 'editar') {
        $id = $_POST['id'] ?? '';
        $nombre = $_POST['nombre'] ?? '';
        $correo = $_POST['correo'] ?? '';
        
        if (!empty($id) && !empty($nombre) && !empty($correo)) {
            $conn = getConnection();
            $stmt = $conn->prepare("UPDATE usuarios SET nombre = ?, correo = ? WHERE id_usuario = ?");
            $stmt->bind_param("ssi", $nombre, $correo, $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Usuario actualizado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar usuario';
                $tipo_mensaje = 'error';
            }
            $stmt->close();
            $conn->close();
        }
    } elseif ($accion === 'eliminar') {
        $id = $_POST['id'] ?? '';
        
        if (!empty($id)) {
            $conn = getConnection();
            $stmt = $conn->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Usuario eliminado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al eliminar usuario';
                $tipo_mensaje = 'error';
            }
            $stmt->close();
            $conn->close();
        }
    }
}

// Obtener lista de usuarios
$conn = getConnection();
$result = $conn->query("SELECT id_usuario, nombre, correo, fecha_registro FROM usuarios ORDER BY nombre");
$usuarios = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background: #f9f9f9;
        }
        
        .mensaje {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .mensaje.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .mensaje.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-edit {
            background: #ffa500;
            color: white;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        table {
            width: 100%;
            background: white;
            border-collapse: collapse;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #667eea;
            color: white;
        }
        
        tr:hover {
            background: #f5f5f5;
        }
        
        .actions {
            display: flex;
            gap: 5px;
        }
    </style>
</head>
<body>
    <?php if ($mensaje): ?>
        <div class="mensaje <?php echo $tipo_mensaje; ?>">
            <?php echo htmlspecialchars($mensaje); ?>
        </div>
    <?php endif; ?>
    
    <div class="form-container">
        <h3>Agregar Nuevo Usuario</h3>
        <form method="POST" action="">
            <input type="hidden" name="accion" value="crear">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="form-group">
                <label>Correo:</label>
                <input type="email" name="correo" required>
            </div>
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="contrasena" required>
            </div>
            <button type="submit" class="btn btn-primary">Agregar Usuario</button>
        </form>
    </div>
    
    <h3>Lista de Usuarios</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Fecha Registro</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?php echo $usuario['id_usuario']; ?></td>
                <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                <td><?php echo htmlspecialchars($usuario['correo']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($usuario['fecha_registro'])); ?></td>
                <td>
                    <div class="actions">
                        <button class="btn btn-edit" onclick="editarUsuario(<?php echo $usuario['id_usuario']; ?>, '<?php echo htmlspecialchars($usuario['nombre']); ?>', '<?php echo htmlspecialchars($usuario['correo']); ?>')">Editar</button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este usuario?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id" value="<?php echo $usuario['id_usuario']; ?>">
                            <button type="submit" class="btn btn-delete">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <script>
        function editarUsuario(id, nombre, correo) {
            const nuevoNombre = prompt('Nuevo nombre:', nombre);
            const nuevoCorreo = prompt('Nuevo correo:', correo);
            
            if (nuevoNombre && nuevoCorreo) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="accion" value="editar">
                    <input type="hidden" name="id" value="${id}">
                    <input type="hidden" name="nombre" value="${nuevoNombre}">
                    <input type="hidden" name="correo" value="${nuevoCorreo}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>