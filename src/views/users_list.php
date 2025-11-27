<?php
// src/views/users_list.php

// Asignación de variables para la paginación
$totalPages = $totalPages ?? 1;
$currentPage = $currentPage ?? 1;
$usersPaginated = $usersPaginated ?? [];
$filter = $filter ?? '';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios API - Agendamientos Estudiantiles</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #eef1f5;
        }
        .card-shadow {
            border: none;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }
        .table thead th {
            background: #0066ff;
            color: #fff;
            font-weight: 600;
        }
        .pagination .page-link {
            color: #000;
        }
        .pagination .active .page-link {
            background-color: #0066ff;
            border-color: #0066ff;
        }
        .header-title {
            font-weight: 800;
            font-size: 2rem;
            color: #004fcc;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center mb-4">
        <div class="col-lg-8 text-center">
            <h1 class="header-title">Listado de Usuarios</h1>
            <p class="text-muted small">Datos obtenidos desde <code>DummyJSON API</code> y guardados en <code>users_api</code>.</p>
        </div>
    </div>

    <!-- Card Contenedor -->
    <div class="card card-shadow p-4">

        <!-- Formulario de búsqueda -->
        <form method="get" class="row g-3 mb-4">
            <div class="col-md-10">
                <input type="text" id="q" name="q" class="form-control form-control-lg" placeholder="Buscar por nombre, apellido, email o ciudad" value="<?= htmlspecialchars($filter ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary btn-lg">Buscar</button>
            </div>
            <div class="col-12 text-end">
                <a href="?" class="text-decoration-none">Limpiar filtros</a>
            </div>
        </form>

        <!-- Tabla -->
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre completo</th>
                        <th>Email</th>
                        <th>Ciudad</th>
                        <th>Universidad</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($usersPaginated)): ?>
                    <tr><td colspan="5" class="py-3">No hay usuarios para mostrar.</td></tr>
                <?php else: ?>
                    <?php foreach ($usersPaginated as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['id'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($u['city'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($u['university'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <?php if ($totalPages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                        <a class="page-link" href="?q=<?= urlencode($filter) ?>&page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
        <?php endif; ?>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
