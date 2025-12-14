<?php
require_once 'config.php';

// Verificar sesion
if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit();
}

$nombre_usuario = $_SESSION['usuario_nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Biblioteca</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .header {
            background: linear-gradient(135deg, #e100ffff 0%, #dbc1f8ff 100%);
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .header h1 {
            font-size: 24px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-info span {
            font-size: 14px;
        }
        
        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid white;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .container {
            display: flex;
            min-height: calc(100vh - 64px);
        }
        
        .sidebar {
            width: 250px;
            background: white;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
            padding: 20px 0;
        }
        
        .menu-item {
            padding: 15px 25px;
            cursor: pointer;
            transition: background 0.3s;
            border-left: 3px solid transparent;
        }
        
        .menu-item:hover {
            background: #f0f0f0;
            border-left-color: #667eea;
        }
        
        .menu-item.active {
            background: #f0f0f0;
            border-left-color: #667eea;
            color: #667eea;
            font-weight: 600;
        }
        
        .content {
            flex: 1;
            padding: 30px;
        }
        
        .content-section {
            display: none;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .content-section.active {
            display: block;
        }
        
        .content-section h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 24px;
        }
        
        .search-box {
            margin-bottom: 20px;
        }
        
        .search-box label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .search-box input {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .books-result {
            margin-top: 20px;
        }
        
        .book-card {
            background: #f9f9f9;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        
        .book-card h3 {
            color: #333;
            margin-bottom: 8px;
        }
        
        .book-card p {
            color: #666;
            font-size: 14px;
            margin: 5px 0;
        }
        
        .loading {
            text-align: center;
            color: #667eea;
            padding: 20px;
        }
        
        .no-results {
            text-align: center;
            color: #999;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Sistema de Biblioteca</h1>
        <div class="user-info">
            <span>Bienvenido, <?php echo htmlspecialchars($nombre_usuario); ?></span>
            <a href="logout.php" class="btn-logout">Cerrar Sesion</a>
        </div>
    </div>
    
    <div class="container">
        <div class="sidebar">
            <div class="menu-item active" onclick="showSection('usuarios')">
                Mantenimiento de Usuarios
            </div>
            <div class="menu-item" onclick="showSection('libros')">
                Mantenimiento de Libros
            </div>
            <div class="menu-item" onclick="showSection('consulta')">
                Consultar por Categoría
            </div>
        </div>
        
        <div class="content">
            <div id="usuarios" class="content-section active">
                <h2>Mantenimiento de Usuarios</h2>
                <iframe src="usuarios.php" style="width:100%; height:600px; border:none;"></iframe>
            </div>
            
            <div id="libros" class="content-section">
                <h2>Mantenimiento de Libros</h2>
                <iframe src="libros.php" style="width:100%; height:600px; border:none;"></iframe>
            </div>
            
            <div id="consulta" class="content-section">
                <h2>Consultar Libros por Categoría</h2>
                <div class="search-box">
                    <label for="categoria">Ingrese la categoria del libro:</label>
                    <input type="text" id="categoria" placeholder="Ej: Ficción, Historia, Ciencia...">
                </div>
                <div id="resultados" class="books-result"></div>
            </div>
        </div>
    </div>
    
    <script>
        function showSection(section) {
            // Ocultar todas las secciones
            document.querySelectorAll('.content-section').forEach(s => {
                s.classList.remove('active');
            });
            
            // Remover clase active de todos los items del menu
            document.querySelectorAll('.menu-item').forEach(item => {
                item.classList.remove('active');
            });
            
            // Mostrar la seccion seleccionada
            document.getElementById(section).classList.add('active');
            
            // Activar el item del menu
            event.target.classList.add('active');
        }
        
        // AJAX para buscar libros por categoría
        const categoriaInput = document.getElementById('categoria');
        const resultadosDiv = document.getElementById('resultados');
        
        let timeout = null;
        
        categoriaInput.addEventListener('input', function() {
            clearTimeout(timeout);
            
            const categoria = this.value.trim();
            
            if (categoria.length < 2) {
                resultadosDiv.innerHTML = '';
                return;
            }
            
            // Mostrar loading
            resultadosDiv.innerHTML = '<div class="loading">Buscando libros...</div>';
            
            // Esperar 500ms antes de hacer la busqueda
            timeout = setTimeout(function() {
                // Hacer la petición AJAX
                fetch('webservice.php?categoria=' + encodeURIComponent(categoria))
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.libros.length > 0) {
                            let html = '';
                            data.libros.forEach(libro => {
                                html += `
                                    <div class="book-card">
                                        <h3>${libro.titulo}</h3>
                                        <p><strong>Autor:</strong> ${libro.autor}</p>
                                        <p><strong>Categoría:</strong> ${libro.categoria}</p>
                                        <p><strong>Descripción:</strong> ${libro.descripcion}</p>
                                    </div>
                                `;
                            });
                            resultadosDiv.innerHTML = html;
                        } else {
                            resultadosDiv.innerHTML = '<div class="no-results">No se encontraron libros en esta categoría</div>';
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        resultadosDiv.innerHTML = '<div class="no-results">Error al buscar libros</div>';
                    });
            }, 500);
        });
    </script>
</body>
</html>