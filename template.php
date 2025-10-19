<?php
// template.php — Shared layout for all assignments
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="This page includes content assisted by AI tools.">
  <title><?php echo htmlspecialchars($pageTitle ?? 'CodeStream Solutions'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<header class="bg-dark text-white py-3 mb-4">
  <div class="container">
    <h1 class="h3 mb-0">CodeStream Solutions</h1>
  </div>
</header>

<nav class="navbar navbar-expand-lg navbar-dark bg-secondary mb-4">
  <div class="container">
    <a class="navbar-brand" href="#">PHP Projects</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a href="invoice.php" class="nav-link">Invoice</a></li>
        <li class="nav-item"><a href="handle-invoice.php" class="nav-link">Handle Invoice</a></li>
        <li class="nav-item"><a href="file-uploads.php" class="nav-link active">File Uploads</a></li>
      </ul>
    </div>
  </div>
</nav>

<main>
  <?php echo $pageContent ?? ''; ?>
</main>

<footer class="bg-dark text-white text-center py-3 mt-4">
  <div class="container">
    <p class="mb-0">&copy; <?php echo date('Y'); ?> CodeStream Solutions</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
