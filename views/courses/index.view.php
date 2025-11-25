<?php ?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Curse de Transport - Transport Manager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/app.css">
</head>

<body class="bg-light">
    <?php include __DIR__ . "/../components/nav.view.php"; ?>

    <div class="page-header">
        <div class="container-lg">
            <h1>
                <i class="bi bi-list-ul me-2"></i>Curse de Transport
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Acasă</a></li>
                    <li class="breadcrumb-item active">Curse</li>
                    <li class="breadcrumb-item active"><a href="/courses/create">Adaugă cursă</a></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container-lg py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <p class="text-muted mb-0">
                    <i class="bi bi-info-circle me-2"></i>Total curse: <strong><?php echo count($courses); ?></strong>
                </p>
            </div>
            <a href="/courses/create" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Adaugă cursă nouă
            </a>
        </div>

        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="bi bi-inbox"></i>
                </div>
                <h3>Nu au fost găsite curse</h3>
                <p>Începeți prin adăugarea unei noi curse de transport.</p>
                <a href="/courses/create" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Adaugă prima cursă
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">
                                <i class="bi bi-tag me-1"></i>Denumire
                            </th>
                            <th scope="col">
                                <i class="bi bi-geo-alt me-1"></i>Plecare
                            </th>
                            <th scope="col">
                                <i class="bi bi-geo me-1"></i>Sosire
                            </th>
                            <th scope="col">
                                <i class="bi bi-clock me-1"></i>Ora Plecării
                            </th>
                            <th scope="col">
                                <i class="bi bi-clock-history me-1"></i>Ora Sosirii
                            </th>
                            <th scope="col">
                                <i class="bi bi-cash-coin me-1"></i>Preț
                            </th>
                            <th scope="col">
                                <i class="bi bi-person me-1"></i>Operator
                            </th>
                            <th scope="col" class="text-center">
                                <i class="bi bi-gear me-1"></i>Acțiuni
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $course): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($course->name); ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($course->start_point); ?></td>
                            <td><?php echo htmlspecialchars($course->end_point); ?></td>
                            <td>
                                <small class="text-muted"><?php echo (new DateTime($course->departure_time))->format("H:i"); ?></small>
                            </td>
                            <td>
                                <small class="text-muted"><?php echo (new DateTime($course->arrival_time))->format("H:i"); ?></small>
                            </td>
                            <td>
                                <span class="badge bg-success">
                                    <?php echo number_format($course->price, 2); ?> RON
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($course->operator); ?></td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="/courses/<?php echo $course->id; ?>" class="btn btn-sm btn-info card-action-btn" title="Detalii">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="/courses/<?php echo $course->id; ?>/edit" class="btn btn-sm btn-warning card-action-btn" title="Editează">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="/courses/<?php echo $course->id; ?>/delete" style="display: inline;" onsubmit="return confirm('Sigur doriți să ștergeți această cursă?');">
                                        <button type="submit" class="btn btn-sm btn-danger card-action-btn" title="Șterge">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <?php include __DIR__ . "/../components/footer.view.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

