<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$id = (int) filter_input(INPUT_GET, 'id');
$name = '';
$error = '';

if ($id > 0) {
    $query = $pdo->prepare('SELECT name FROM categories WHERE id = ?');
    $query->execute([$id]);
    $name = $query->fetchColumn();
    if ($name === false) {
        redirectTo('categories.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) filter_input(INPUT_POST, 'name'));
    if ($name === '') {
        $error = 'Nama kategori diperlukan.';
    } else {
        try {
            if ($id > 0) {
                $pdo->prepare('UPDATE categories SET name = ? WHERE id = ?')->execute([$name, $id]);
            } else {
                $pdo->prepare('INSERT INTO categories (name) VALUES (?)')->execute([$name]);
            }
            redirectTo('categories.php');
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = 'Rekod tidak dapat disimpan.';
        }
    }
}

$title = $id > 0 ? 'Kemas Kini Kategori' : 'Tambah Kategori';
require __DIR__ . '/header.php';
?>
<?= $error !== '' ? '<p class="alert alert-danger">' . escape($error) . '</p>' : '' ?>
<form method="post" class="col-md-6">
  <label class="form-label" for="name">Nama</label>
  <input class="form-control mb-3" id="name" name="name" value="<?= escape($name) ?>">
  <button class="btn btn-primary">Simpan</button>
</form>
<?php require __DIR__ . '/footer.php'; ?>