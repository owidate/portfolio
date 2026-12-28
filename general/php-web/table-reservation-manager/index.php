<?php
session_start();
$fields = ['guest' => 'text', 'seats' => 'number', 'reserved_on' => 'date'];
$db = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec('CREATE TABLE IF NOT EXISTS records (id INTEGER PRIMARY KEY, ' . implode(', ', array_map(fn($f) => "\"$f\" TEXT", array_keys($fields))) . ')');
$_SESSION['token'] ??= bin2hex(random_bytes(16));
function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['token'], $_POST['token'] ?? '')) { http_response_code(403); exit('Invalid token'); }
    $id = (int) ($_POST['id'] ?? 0);
    if (isset($_POST['delete'])) {
        $db->prepare('DELETE FROM records WHERE id = ?')->execute([$id]);
    } else {
        $data = [];
        foreach ($fields as $f => $type) {
            $data[] = $v = trim($_POST[$f] ?? '');
            if ($v === '' || ($type === 'number' && !is_numeric($v))) { http_response_code(422); exit("Invalid $f"); }
        }
        $cols = array_map(fn($f) => "\"$f\"", array_keys($fields));
        if ($id) {
            $db->prepare('UPDATE records SET ' . implode(' = ?, ', $cols) . ' = ? WHERE id = ?')->execute([...$data, $id]);
        } else {
            $db->prepare('INSERT INTO records (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')')->execute($data);
        }
    }
    header('Location: index.php'); exit;
}
$edit = [];
if (isset($_GET['edit'])) {
    $s = $db->prepare('SELECT * FROM records WHERE id = ?'); $s->execute([(int) $_GET['edit']]);
    $edit = $s->fetch(PDO::FETCH_ASSOC) ?: [];
}
$rows = $db->query('SELECT * FROM records ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<meta charset="utf-8"><title>Table Reservation</title>
<style>body{font-family:sans-serif;max-width:800px;margin:2rem auto}td,th{border:1px solid #ccc;padding:6px}input{margin:3px}</style>
<h1>Table Reservation Manager</h1>
<form method="post">
  <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
  <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
  <?php foreach ($fields as $f => $type): ?>
    <input type="<?= $type ?>" step="any" name="<?= $f ?>" placeholder="<?= $f ?>" value="<?= e($edit[$f] ?? '') ?>" required>
  <?php endforeach ?>
  <button>Save</button>
</form>
<table>
<?php foreach ($rows as $r): ?>
  <tr>
    <?php foreach ($fields as $f => $type): ?><td><?= e($r[$f]) ?></td><?php endforeach ?>
    <td><a href="?edit=<?= $r['id'] ?>">Edit</a>
      <form method="post" style="display:inline">
        <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
        <input type="hidden" name="id" value="<?= $r['id'] ?>">
        <button name="delete">Delete</button>
      </form></td>
  </tr>
<?php endforeach ?>
</table>
