<?php

$activePage = $view ?? 'form';
$baseUrl = '/';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? 'CFDI'); ?></title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/custom.css">
    <style>
        .sticky { 
            position: sticky;
            top: 0px;
            background-color: var(--bs-body-bg);
            z-index: 1;
        }
    </style>
</head>
<body>

    <main class="container main-container my-5">

        <?php if ($activePage === 'json') : ?>
            <?php require __DIR__ . '/json_view.php'; ?>
        <?php else : ?>
            <?php require __DIR__ . '/form_view.php'; ?>
        <?php endif; ?>
       
    </main>

    <footer class="footer mt-auto py-3">
        <div class="container text-center">
            <span class="text-muted">© <?php echo date('Y'); ?> Designed by Daniel Rodriguez.</span>
        </div>
    </footer>

    <script src="/js/bootstrap.bundle.min.js"></script>
</body>
</html>
