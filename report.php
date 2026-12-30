<?php require_once __DIR__ .
'/db.php'; require_once __DIR__ .
'/helpers.php';

// LEFT JOIN mengekalkan kategori tanpa peralatan
$rows = $pdo->query(
    'SELECT c.name, COUNT(e.id) AS types, COALESCE(SUM(e.quantity), 0) AS units
    FROM categories c
    LEFT JOIN equipment e ON e.category_id = c.id
    GROUP BY c.id, c.name
    ORDER BY units DESC'
    )->fetchAll();
    
    $title = 'Laporan Mengikut Kategori.';
    require __DIR__ . '/header.php';
    ?>
    <table class="table">
        <tr>
            <th>Kategori</th>
            <th>Jenis peralatan</th>
            <th>Jumlah unit</th>
        </tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= escape($row['name']) ?></td>
                <td><?= $row['types'] ?></td>
                <td><?= $row['units'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <?php
$top = $pdo->query(
    'SELECT e.name, SUM(li.quantity) AS total
     FROM equipment e
     JOIN loan_items li ON li.equipment_id = e.id
     GROUP BY e.id, e.name
     ORDER BY total DESC
     LIMIT 5'
)->fetchAll();
?>
<h2 class="h4">5 Peralatan Paling Banyak Dipinjam</h2>
<table class="table">
  <tr><th>Nama</th><th>Jumlah dipinjam</th></tr>
  <?php foreach ($top as $row): ?>
  <tr>
    <td><?= escape($row['name']) ?></td>
    <td><?= $row['total'] ?></td>
  </tr>
  <?php endforeach; ?>
</table>

    <?php require __DIR__. '/footer.php'; ?>
