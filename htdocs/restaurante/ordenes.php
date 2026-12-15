<?php
require 'db.php';

// Crear Orden con Transacción
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_orden'])) {
    $cliente_id = $_POST['cliente_id'];
    $cantidades = $_POST['cantidad'] ?? []; // Array [menu_id => cantidad]

    try {
        $pdo->beginTransaction();

        // 1. Insertar cabecera de orden
        $stmt = $pdo->prepare("INSERT INTO Ordenes (cliente_id, total) VALUES (?, 0)");
        $stmt->execute([$cliente_id]);
        $orden_id = $pdo->lastInsertId();

        $total_orden = 0;

        // 2. Insertar detalles
        $stmtPrecio = $pdo->prepare("SELECT precio FROM Menus WHERE menu_id = ?");
        $stmtDetalle = $pdo->prepare("INSERT INTO Detalle_Orden (orden_id, menu_id, cantidad, subtotal) VALUES (?, ?, ?, ?)");

        foreach ($cantidades as $menu_id => $cant) {
            $cant = (int)$cant;
            if ($cant > 0) {
                $stmtPrecio->execute([$menu_id]);
                $precio = $stmtPrecio->fetchColumn();
                $subtotal = $precio * $cant;
                $total_orden += $subtotal;

                $stmtDetalle->execute([$orden_id, $menu_id, $cant, $subtotal]);
            }
        }

        if ($total_orden == 0) {
            throw new Exception("Debe seleccionar al menos un plato.");
        }

        // 3. Actualizar total de la orden
        $stmtUpdate = $pdo->prepare("UPDATE Ordenes SET total = ? WHERE orden_id = ?");
        $stmtUpdate->execute([$total_orden, $orden_id]);

        $pdo->commit();
        header("Location: ordenes.php?ok=1");
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}

// Cambiar estado de orden
if (isset($_GET['estado']) && isset($_GET['id'])) {
    $stmt = $pdo->prepare("UPDATE Ordenes SET estado = ? WHERE orden_id = ?");
    $stmt->execute([$_GET['estado'], $_GET['id']]);
    header("Location: ordenes.php");
    exit;
}

$clientes = $pdo->query("SELECT * FROM Clientes ORDER BY nombre")->fetchAll();
$menusDisp = $pdo->query("SELECT * FROM Menus WHERE disponible = 1")->fetchAll();

// Obtener órdenes con nombre de cliente
$ordenes = $pdo->query("
    SELECT o.*, CONCAT(c.nombre, ' ', c.apellido) AS cliente 
    FROM Ordenes o 
    JOIN Clientes c ON o.cliente_id = c.cliente_id 
    ORDER BY o.orden_id DESC
")->fetchAll();

include 'header.php';
?>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row">
    <!-- Nueva Orden -->
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark fw-bold">Registrar Nueva Orden</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Seleccionar Cliente</label>
                        <select name="cliente_id" class="form-select" required>
                            <option value="">-- Elija un cliente --</option>
                            <?php foreach ($clientes as $c): ?>
                                <option value="<?= $c['cliente_id'] ?>"><?= htmlspecialchars($c['nombre'] . ' ' . $c['apellido']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <label class="form-label">Platos Disponibles (Indique cantidad)</label>
                    <div class="list-group mb-3">
                        <?php foreach ($menusDisp as $m): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= htmlspecialchars($m['nombre']) ?></strong><br>
                                <small class="text-muted">$<?= number_format($m['precio'], 2) ?></small>
                            </div>
                            <input type="number" name="cantidad[<?= $m['menu_id'] ?>]" value="0" min="0" max="50" class="form-control w-25 text-center">
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <button type="submit" name="crear_orden" class="btn btn-warning w-100 fw-bold">Generar Orden</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Historial de Órdenes -->
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Órdenes Registradas</div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th># Orden</th>
                            <th>Cliente</th>
                            <th>Detalle</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ordenes as $o): ?>
                        <?php
                            $stmtDet = $pdo->prepare("
                                SELECT d.cantidad, m.nombre 
                                FROM Detalle_Orden d 
                                JOIN Menus m ON d.menu_id = m.menu_id 
                                WHERE d.orden_id = ?
                            ");
                            $stmtDet->execute([$o['orden_id']]);
                            $detalles = $stmtDet->fetchAll();
                        ?>
                        <tr>
                            <td><strong>#<?= $o['orden_id'] ?></strong><br><small class="text-muted"><?= date('d/m H:i', strtotime($o['fecha'])) ?></small></td>
                            <td><?= htmlspecialchars($o['cliente']) ?></td>
                            <td>
                                <ul class="mb-0 ps-3 small">
                                    <?php foreach ($detalles as $d): ?>
                                        <li><?= $d['cantidad'] ?>x <?= htmlspecialchars($d['nombre']) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </td>
                            <td class="fw-bold">$<?= number_format($o['total'], 2) ?></td>
                            <td>
                                <span class="badge <?= $o['estado'] == 'Completada' ? 'bg-success' : ($o['estado'] == 'Cancelada' ? 'bg-danger' : 'bg-info text-dark') ?>">
                                    <?= $o['estado'] ?>
                                </span>
                                <?php if ($o['estado'] == 'Pendiente'): ?>
                                    <div class="mt-1">
                                        <a href="?id=<?= $o['orden_id'] ?>&estado=Completada" class="btn btn-xs btn-outline-success py-0 px-1" style="font-size: 0.75rem;">✓</a>
                                        <a href="?id=<?= $o['orden_id'] ?>&estado=Cancelada" class="btn btn-xs btn-outline-danger py-0 px-1" style="font-size: 0.75rem;">✕</a>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div></body></html>
