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
        $titulo = $_POST['titulo'] ?? '';
        $autor = $_POST['autor'] ?? '';
        $categoria = $_POST['categoria'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        if (!empty($titulo) && !empty($autor) && !empty($categoria)) {
            $conn = getConnection();
            $stmt = $conn->prepare("INSERT INTO libros (titulo, autor, categoria, descripcion) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $titulo, $autor, $categoria, $descripcion);
            
            if ($stmt->execute()) {
                $mensaje = 'Libro creado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al crear libro';
                $tipo_mensaje = 'error';
            }
            $stmt->close();
            $conn->close();
        }
    } elseif ($accion === 'editar') {
        $id = $_POST['id'] ?? '';
        $titulo = $_POST['titulo'] ?? '';
        $autor = $_POST['autor'] ?? '';
        $categoria = $_POST['categoria'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        
        if (!empty($id) && !empty($titulo) && !empty($autor) && !empty($categoria)) {
            $conn = getConnection();
            $stmt = $conn->prepare("UPDATE libros SET titulo = ?, autor = ?, categoria = ?, descripcion = ? WHERE id_libro = ?");
            $stmt->bind_param("ssssi", $titulo, $autor, $categoria, $descripcion, $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Libro actualizado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al actualizar libro';
                $tipo_mensaje = 'error';
            }
            $stmt->close();
            $conn->close();
        }
    } elseif ($accion === 'eliminar') {
        $id = $_POST['id'] ?? '';
        
        if (!empty($id)) {
            $conn = getConnection();
            $stmt = $conn->prepare("DELETE FROM libros WHERE id_libro = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                $mensaje = 'Libro eliminado exitosamente';
                $tipo_mensaje = 'success';
            } else {
                $mensaje = 'Error al eliminar libro';
                $tipo_mensaje = 'error';
            }
            $stmt->close();
            $conn->close();
        }
    }
}

// Obtener lista de libros
$conn = getConnection();
$result = $conn->query("SELECT id_libro, titulo, autor, categoria, descripcion, fecha_registro FROM libros ORDER BY titulo");
$libros = $result->fetch_all(MYSQLI_ASSOC);
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libros</title>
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
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .form-group textarea {
            min-height: 80px;
            resize: vertical;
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
        
        .descripcion-corta {
            max-width: 200px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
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
        <h3>Agregar Nuevo Libro</h3>
        <form method="POST" action="">
            <input type="hidden" name="accion" value="crear">
            <div class="form-group">
                <label>Titulo:</label>
                <input type="text" name="titulo" required>
            </div>
            <div class="form-group">
                <label>Autor:</label>
                <input type="text" name="autor" required>
            </div>
            <div class="form-group">
                <label>Categoria:</label>
                <input type="text" name="categoria" required>
            </div>
            <div class="form-group">
                <label>Descripcion:</label>
                <textarea name="descripcion"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Agregar Libro</button>
        </form>
    </div>
    
    <h3>Lista de Libros</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>Autor</th>
                <th>Categoria</th>
                <th>Descripcion</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($libros as $libro): ?>
            <tr>
                <td><?php echo $libro['id_libro']; ?></td>
                <td><?php echo htmlspecialchars($libro['titulo']); ?></td>
                <td><?php echo htmlspecialchars($libro['autor']); ?></td>
                <td><?php echo htmlspecialchars($libro['categoria']); ?></td>
                <td>
                    <div class="descripcion-corta" title="<?php echo htmlspecialchars($libro['descripcion']); ?>">
                        <?php echo htmlspecialchars($libro['descripcion']); ?>
                    </div>
                </td>
                <td>
                    <div class="actions">
                        <button class="btn btn-edit" onclick='editarLibro(<?php echo json_encode($libro); ?>)'>Editar</button>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('¿Está seguro de eliminar este libro?');">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id" value="<?php echo $libro['id_libro']; ?>">
                            <button type="submit" class="btn btn-delete">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <script>
        function editarLibro(libro) {
            const nuevoTitulo = prompt('Nuevo título:', libro.titulo);
            if (!nuevoTitulo) return;
            
            const nuevoAutor = prompt('Nuevo autor:', libro.autor);
            if (!nuevoAutor) return;
            
            const nuevaCategoria = prompt('Nueva categoría:', libro.categoria);
            if (!nuevaCategoria) return;
            
            const nuevaDescripcion = prompt('Nueva descripción:', libro.descripcion);
            
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="accion" value="editar">
                <input type="hidden" name="id" value="${libro.id_libro}">
                <input type="hidden" name="titulo" value="${nuevoTitulo}">
                <input type="hidden" name="autor" value="${nuevoAutor}">
                <input type="hidden" name="categoria" value="${nuevaCategoria}">
                <input type="hidden" name="descripcion" value="${nuevaDescripcion || ''}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>