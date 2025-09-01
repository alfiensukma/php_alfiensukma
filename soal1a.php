<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <!-- Form no. 1 -->
    <div class="container d-flex justify-content-center align-items-center">
        <form action="" class="mt-4" method="get">
            <div class="row mb-3 align-items-center">
                <label class="col-sm-auto col-form-label">Inputkan jumlah baris</label>
                <div class="col-sm-4">
                    <input type="number" min="1" name="row" id="row" class="form-control" placeholder="Contoh: 1" required>
                </div>
            </div>
            <div class="row mb-3 align-items-center">
                <label class="col-sm-auto col-form-label">Inputkan jumlah kolom</label>
                <div class="col-sm-4">
                    <input type="number" min="1" name="col" id="col" class="form-control" placeholder="Contoh: 3" required>
                </div>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-success">Submit</button>
            </div>
        </form>
    </div>

    <?php
        $result = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cell'])) {
            $result = $_POST['cell'];
        }
    ?>

    <!-- Form No. 2 -->
    <?php
        if (isset($_GET['row'], $_GET['col'])) {
            $row = max(1, (int)$_GET['row']);
            $col = max(1, (int)$_GET['col']);
    ?>
            <div class="container mt-4">
                <form method="post" action="">
                    <?php for ($i = 1; $i <= $row; $i++): ?>
                    <div class="row justify-content-center mb-2">
                        <?php for ($j = 1; $j <= $col; $j++): ?>
                        <div class="col-auto d-flex align-items-center">
                            <label class="me-2"><?= $i . '.' . $j ?>:</label>
                            <input type="text" name="cell[<?= $i ?>][<?= $j ?>]" class="form-control" style="width: 50px;" required>
                        </div>
                        <?php endfor; ?>
                    </div>
                    <?php endfor; ?>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </form>
            </div>
    <?php
        }
    ?>

    <!-- Result -->
    <?php if ($result): ?>
        <div class="container mt-4">
            <h5>Result:</h5>
            <?php foreach ($result as $i => $rowData): ?>
                <?php foreach ($rowData as $j => $val): ?>
                <p><?= $i . '.' . $j ?>: <?= $val ?></p>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>