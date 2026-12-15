<?php
require 'db.php';

// Crear plato
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_menu'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $disponible = isset($_POST['disponible']) ? 1 : 0;

    $stmt = $pdo->prepare("INSERT INTO Menus (nombre, descripcion, precio, disponible) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nombre, $descripcion, $precio, $disponible]);
    header("Location: index.php");
    exit;
}

// Cambiar disponibilidad
if (isset($_GET['toggle'])) {
    $stmt = $pdo->prepare("UPDATE Menus SET disponible = NOT disponible WHERE menu_id = ?");
    $stmt->execute([$_GET['toggle']]);
    header("Location: index.php");
    exit;
}

// Eliminar plato
if (isset($_GET['eliminar'])) {
    $stmt = $pdo->prepare("DELETE FROM Menus WHERE menu_id = ?");
    $stmt->execute([$_GET['eliminar']]);
    header("Location: index.php");
    exit;
}

$menus = $pdo->query("SELECT * FROM Menus ORDER BY menu_id DESC")->fetchAll();
include 'header.php';
?>

<div class="row">
    <!-- Formulario -->
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Nuevo Plato</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Plato</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio ($)</label>
                        <input type="number" step="0.01" name="precio" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="disponible" class="form-check-input" id="disp" checked>
                        <label class="form-check-label" for="disp">Disponible</label>
                    </div>
                    <button type="submit" name="crear_menu" class="btn btn-primary w-100">Guardar Plato</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Listado -->
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Carta del Restaurante</div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Plato</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menus as $m): ?>
                        <tr>
                            <td><?= $m['menu_id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($m['nombre']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($m['descripcion']) ?></small>
                            </td>
                            <td>$<?= number_format($m['precio'], 2) ?></td>
                            <td>
                                <a href="?toggle=<?= $m['menu_id'] ?>" class="badge text-decoration-none <?= $m['disponible'] ? 'bg-success' : 'bg-secondary' ?>">
                                    <?= $m['disponible'] ? 'Disponible' : 'Agotado' ?>
                                </a>
                            </td>
                            <td>
                                <a href="?eliminar=<?= $m['menu_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar plato?')">Eliminar</a>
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
