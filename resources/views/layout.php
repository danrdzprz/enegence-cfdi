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

        .custom-links > a:hover {
            background-size: 0 3px, 100% 3px;
        }

        .custom-links > a {
            color: rgb(0, 0, 0);
            text-decoration: none;
            padding-bottom: 3px;
            background:
            linear-gradient(to right, rgb(0 0 0), rgb(2 2 7)), 
            linear-gradient(to right, rgb(255 223 48), rgb(255 223 48), rgb(255 223 48));
            background-size: 100% 3px, 0 3px;
            background-position: 100% 100%, 0 100%;
            background-repeat: no-repeat;
            transition: background-size 400ms;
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
