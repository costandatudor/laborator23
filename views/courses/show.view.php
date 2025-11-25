<?php ?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalii Cursă - Transport Manager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/app.css">
</head>

<body class="bg-light">
    <?php include __DIR__ . "/../components/nav.view.php"; ?>

    <div class="page-header">
        <div class="container-lg">
            <h1>
                <i class="bi bi-info-circle me-2"></i>Detalii Cursă
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Acasă</a></li>
                    <li class="breadcrumb-item"><a href="/courses">Curse</a></li>
                    <li class="breadcrumb-item active"><?php echo htmlspecialchars($course->name); ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container-lg py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card course-card shadow-sm">
                    <div class="card-body p-4">
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h3 class="mb-3">
                                    <i class="bi bi-bus-front me-2 text-primary"></i><?php echo htmlspecialchars($course->name); ?>
                                </h3>
                            </div>
                            <div class="col-md-6 text-end">
                                <span class="badge bg-success" style="font-size: 1rem;">
                                    <?php echo number_format($course->price, 2); ?> RON
                                </span>
                            </div>
                        </div>

                        <hr>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">
                                    <i class="bi bi-geo-alt me-2"></i>Punct Plecare
                                </label>
                                <p class="h5"><?php echo htmlspecialchars($course->start_point); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">
                                    <i class="bi bi-geo me-2"></i>Punct Sosire
                                </label>
                                <p class="h5"><?php echo htmlspecialchars($course->end_point); ?></p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">
                                    <i class="bi bi-clock me-2"></i>Ora Plecării
                                </label>
                                <p class="h5"><?php echo (new DateTime($course->departure_time))->format("H:i"); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">
                                    <i class="bi bi-clock-history me-2"></i>Ora Sosirii
                                </label>
                                <p class="h5"><?php echo (new DateTime($course->arrival_time))->format("H:i"); ?></p>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">
                                    <i class="bi bi-person me-2"></i>Operator
                                </label>
                                <p class="h5"><?php echo htmlspecialchars($course->operator); ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted">
                                    <i class="bi bi-cash-coin me-2"></i>Preț
                                </label>
                                <p class="h5"><?php echo number_format($course->price, 2); ?> RON</p>
                            </div>
                        </div>

                        <hr>

                        <div class="d-flex gap-2">
                            <a href="/courses/<?php echo $course->id; ?>/edit" class="btn btn-warning">
                                <i class="bi bi-pencil me-2"></i>Editează
                            </a>
                            <form method="POST" action="/courses/<?php echo $course->id; ?>/delete" style="display: inline;" onsubmit="return confirm('Sigur doriți să ștergeți această cursă?');">
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-trash me-2"></i>Șterge
                                </button>
                            </form>
                            <a href="/courses" class="btn btn-secondary ms-auto">
                                <i class="bi bi-arrow-left me-2"></i>Înapoi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . "/../components/footer.view.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
