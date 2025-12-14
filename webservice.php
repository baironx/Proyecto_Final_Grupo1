<?php
require_once 'config.php';

header('Content-Type: application/json');

// Verificar que sea una peticion GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

// Obtener la categoria del parametro GET
$categoria = $_GET['categoria'] ?? '';

if (empty($categoria)) {
    echo json_encode(['success' => false, 'message' => 'Categoría no especificada']);
    exit();
}

try {
    $conn = getConnection();
    
    // Buscar libros por categoria (busqueda parcial)
    $stmt = $conn->prepare("SELECT id_libro, titulo, autor, categoria, descripcion FROM libros WHERE categoria LIKE ? ORDER BY titulo");
    $busqueda = "%{$categoria}%";
    $stmt->bind_param("s", $busqueda);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $libros = [];
    while ($row = $result->fetch_assoc()) {
        $libros[] = [
            'id' => $row['id_libro'],
            'titulo' => $row['titulo'],
            'autor' => $row['autor'],
            'categoria' => $row['categoria'],
            'descripcion' => $row['descripcion']
        ];
    }
    
    $stmt->close();
    $conn->close();
    
    echo json_encode([
        'success' => true,
        'libros' => $libros,
        'total' => count($libros)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al buscar libros: ' . $e->getMessage()
    ]);
}
?>