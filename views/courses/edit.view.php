<?php
$errors = $_SESSION['errors'] ?? [];
$old_data = $_SESSION['old_data'] ?? $course;
?>
<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editează Cursă - Transport Manager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/css/app.css">
</head>

<body class="bg-light">
    <?php include __DIR__ . "/../components/nav.view.php"; ?>

    <div class="page-header">
        <div class="container-lg">
            <h1>
                <i class="bi bi-pencil me-2"></i>Editează Cursă
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Acasă</a></li>
                    <li class="breadcrumb-item"><a href="/courses">Curse</a></li>
                    <li class="breadcrumb-item"><a href="/courses/<?php echo $course->id; ?>"><?php echo htmlspecialchars($course->name); ?></a></li>
                    <li class="breadcrumb-item active">Editează</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container-lg py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card course-card shadow-sm">
                    <div class="card-header bg-white">
                        <div>
                            <h2 class="h5 mb-0 fw-bold">
                                <i class="bi bi-pencil me-2"></i>Editează cursă
                            </h2>
                            <small class="text-muted">Modifică detaliile cursei de transport</small>
                        </div>
                    </div>

                    <form action="/courses/<?php echo $course->id; ?>" method="POST" class="card-body needs-validation" novalidate>
                        <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>Erori în formular:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="bi bi-tag me-1"></i>Denumire cursă <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control <?php echo isset($errors["name"]) ? "is-invalid" : ""; ?>" 
                                   id="name" name="name" placeholder="Ex: București - Cluj" 
                                   value="<?php echo htmlspecialchars($old_data->name ?? ""); ?>" required>
                            <div class="invalid-feedback">
                                <?php echo $errors["name"] ?? "Acest câmp este obligatoriu"; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="operator" class="form-label">
                                <i class="bi bi-person me-1"></i>Operator <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="operator" name="operator" 
                                   placeholder="Ex: TransportExpress" value="<?php echo htmlspecialchars($old_data->operator ?? ""); ?>" required>
                            <div class="invalid-feedback">
                                Acest câmp este obligatoriu
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="start_point" class="form-label">
                                    <i class="bi bi-geo-alt me-1"></i>Punct plecare <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control <?php echo isset($errors["start_point"]) ? "is-invalid" : ""; ?>" 
                                       id="start_point" name="start_point" placeholder="Ex: Gara de Nord, București" 
                                       value="<?php echo htmlspecialchars($old_data->start_point ?? ""); ?>" required>
                                <div class="invalid-feedback">
                                    <?php echo $errors["start_point"] ?? "Acest câmp este obligatoriu"; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="end_point" class="form-label">
                                    <i class="bi bi-geo me-1"></i>Punct sosire <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control <?php echo isset($errors["end_point"]) ? "is-invalid" : ""; ?>" 
                                       id="end_point" name="end_point" placeholder="Ex: Gara Centrală, Cluj" 
                                       value="<?php echo htmlspecialchars($old_data->end_point ?? ""); ?>" required>
                                <div class="invalid-feedback">
                                    <?php echo $errors["end_point"] ?? "Acest câmp este obligatoriu"; ?>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label for="departure_time" class="form-label">
                                    <i class="bi bi-clock me-1"></i>Ora plecării <span class="text-danger">*</span>
                                </label>
                                <input type="time" class="form-control <?php echo isset($errors["departure_time"]) ? "is-invalid" : ""; ?>" 
                                       id="departure_time" name="departure_time" 
                                       value="<?php echo htmlspecialchars($old_data->departure_time ?? ""); ?>" required>
                                <div class="invalid-feedback">
                                    <?php echo $errors["departure_time"] ?? "Format oră invalid"; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="arrival_time" class="form-label">
                                    <i class="bi bi-clock-history me-1"></i>Ora sosirii
                                </label>
                                <input type="time" class="form-control <?php echo isset($errors["arrival_time"]) ? "is-invalid" : ""; ?>" 
                                       id="arrival_time" name="arrival_time" 
                                       value="<?php echo htmlspecialchars($old_data->arrival_time ?? ""); ?>">
                                <div class="invalid-feedback">
                                    <?php echo $errors["arrival_time"] ?? "Format oră invalid"; ?>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label for="price" class="form-label">
                                <i class="bi bi-cash-coin me-1"></i>Preț (RON) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control <?php echo isset($errors["price"]) ? "is-invalid" : ""; ?>" 
                                   id="price" name="price" placeholder="Ex: 100.50" step="0.01" min="0" 
                                   value="<?php echo htmlspecialchars($old_data->price ?? ""); ?>" required>
                            <div class="invalid-feedback">
                                <?php echo $errors["price"] ?? "Preț valid obligatoriu"; ?>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <a href="/courses/<?php echo $course->id; ?>" class="btn btn-secondary">
                                <i class="bi bi-x-lg me-1"></i>Anulare
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i>Salvează modificări
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . "/../components/footer.view.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Form validation
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.querySelectorAll('.needs-validation');
                Array.prototype.slice.call(forms).forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            });
        })();

        // Auto-hide alerts after 5 seconds
        document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
            setTimeout(function() {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    </script>
</body>

</html>

<?php
unset($_SESSION["errors"]);
unset($_SESSION["old_data"]);
?>
