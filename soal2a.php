<?php
require __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$dsn  = "pgsql:host={$_ENV['DB_HOST']};port={$_ENV['DB_PORT']};dbname={$_ENV['DB_NAME']};";
$user = $_ENV['DB_USERNAME'];
$pass = $_ENV['DB_PASSWORD'];

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo "DB connection failed: " . htmlspecialchars($e->getMessage());
    exit;
}

$q = trim($_GET['q'] ?? '');
$like = '%' . $q . '%';

$sql = "
    SELECT h.name AS hobby, COUNT(ph.person_id) AS person_count
    FROM public.hobby h
    JOIN public.person_hobby ph ON h.id = ph.hobby_id
    WHERE h.name ILIKE :q
    GROUP BY h.name
    ORDER BY person_count DESC, h.name ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute([':q' => $like]);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Document</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="bg-light">

    <div class="container py-4">
        <h3 class="mb-3">Hobby & Person Count</h3>

        <form class="row g-2 mb-3" method="get" action="">
            <div class="col-sm-6 col-md-4">
                <input type="text" class="form-control" name="q" placeholder="Cari hobby..."
                    value="<?= htmlspecialchars($q) ?>">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary" type="submit">Search</button>
                <a class="btn btn-outline-secondary" href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>">Reset</a>
            </div>
        </form>

        <div class="text-muted mb-2">
            <?= count($rows) ?> hasil<?= $q !== '' ? ' untuk kata kunci "' . htmlspecialchars($q) . '"' : '' ?>.
        </div>

        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:60%">Hobby</th>
                        <th style="width:40%">Person Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$rows): ?>
                    <tr>
                        <td colspan="2" class="text-center text-muted py-4">Tidak ada data.</td>
                    </tr>
                    <?php else: ?>
                    <?php foreach ($rows as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['hobby']) ?></td>
                        <td><?= (int)$r['person_count'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>