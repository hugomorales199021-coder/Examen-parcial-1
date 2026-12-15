<?php
require 'db.php';

// Registrar cliente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_cliente'])) {
    $stmt = $pdo->prepare("INSERT INTO Clientes (nombre, apellido, email, telefono) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['nombre'], $_POST['apellido'], $_POST['email'], $_POST['telefono']]);
    header("Location: clientes.php");
    exit;
}

// Eliminar cliente
if (isset($_GET['eliminar'])) {
    $stmt = $pdo->prepare("DELETE FROM Clientes WHERE cliente_id = ?");
    $stmt->execute([$_GET['eliminar']]);
    header("Location: clientes.php");
    exit;
}

$clientes = $pdo->query("SELECT * FROM Clientes ORDER BY cliente_id DESC")->fetchAll();
include 'header.php';
?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">Registrar Cliente</div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellido</label>
                        <input type="text" name="apellido" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control">
                    </div>
                    <button type="submit" name="crear_cliente" class="btn btn-success w-100">Guardar Cliente</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Directorio de Clientes</div>
            <div class="card-body table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre Completo</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $c): ?>
                        <tr>
                            <td><?= $c['cliente_id'] ?></td>
                            <td><?= htmlspecialchars($c['nombre'] . ' ' . $c['apellido']) ?></td>
                            <td><?= htmlspecialchars($c['email']) ?></td>
                            <td><?= htmlspecialchars($c['telefono']) ?></td>
                            <td>
                                <a href="?eliminar=<?= $c['cliente_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar cliente?')">Eliminar</a>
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
