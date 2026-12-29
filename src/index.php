<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli(getenv('DB_HOST'), getenv('DB_USER'), getenv('DB_PASSWORD'), getenv('DB_NAME'));
$db->set_charset('utf8mb4');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hapus'])) {
        $q = $db->prepare('DELETE FROM tugas WHERE id = ?');
        $q->bind_param('i', $_POST['hapus']);
        $q->execute();
    } elseif (trim($_POST['judul'] ?? '') !== '') {
        $judul = trim($_POST['judul']);
        $q = $db->prepare('INSERT INTO tugas (judul) VALUES (?)');
        $q->bind_param('s', $judul);
        $q->execute();
    }
    header('Location: /');
    exit;
}
$daftar = $db->query('SELECT id, judul FROM tugas ORDER BY id DESC');
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Catatan Tugas</title>
<style>
body{font-family:sans-serif;max-width:480px;margin:40px auto;padding:0 16px}
form{display:flex;gap:8px}
input{flex:1;padding:8px}
li{margin:8px 0}
li form{display:inline;margin-left:8px}
</style>
</head>
<body>
<h1>Catatan Tugas</h1>
<form method="post">
  <input name="judul" placeholder="Tulis tugas baru" maxlength="200" required>
  <button>Tambah</button>
</form>
<ul>
<?php foreach ($daftar as $t): ?>
  <li><?= htmlspecialchars($t['judul']) ?>
    <form method="post"><button name="hapus" value="<?= $t['id'] ?>">Hapus</button></form>
  </li>
<?php endforeach; ?>
</ul>
</body>
</html>
