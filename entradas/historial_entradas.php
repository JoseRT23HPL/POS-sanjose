<?php
$page_title = 'Historial de Entradas';
$page_subtitle = 'Consulta de recepciones';
$page_icon = 'fas fa-history';

require_once __DIR__ . '/../config.php';
include BASE_PATH . 'layout/header.php';
include BASE_PATH . 'layout/modales.php';

$entradas = $mysqli->query("
    SELECT e.*, u.nombre as usuario_nombre,
           (SELECT COUNT(*) FROM entrada_detalle WHERE entrada_id = e.id) as productos,
           (SELECT SUM(cantidad) FROM entrada_detalle WHERE entrada_id = e.id) as total_unidades
    FROM entradas e
    LEFT JOIN usuarios u ON e.usuario_id = u.id
    ORDER BY e.fecha_entrada DESC
    LIMIT 50
");
?>

<div class="content-wrapper">
    <div class="card-container">
        <div class="card-header">
            <h3><i class="fas fa-history me-2"></i>Historial de Entradas</h3>
        </div>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Usuario</th>
                        <th>Productos</th>
                        <th>Unidades</th>
                        <th>Observaciones</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($e = $entradas->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?php echo $e['folio']; ?></strong></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($e['fecha_entrada'])); ?></td>
                        <td><?php echo htmlspecialchars($e['usuario_nombre']); ?></td>
                        <td><?php echo $e['productos']; ?></td>
                        <td><?php echo $e['total_unidades']; ?></td>
                        <td><?php echo htmlspecialchars($e['observaciones'] ?: '-'); ?></td>
                        <td>
                            <a href="entrada_detalle.php?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include BASE_PATH . 'layout/footer.php'; ?>