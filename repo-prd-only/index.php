<?php
require __DIR__ . '/includes/db.php';
$page = $_GET['page'] ?? 'beranda';

function head(string $title): void { ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?> - Portal Akademik</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="top">
  <strong>Portal Akademik</strong>
  <nav>
    <a href="?page=beranda">Beranda</a>
    <a href="?page=ringkasan">Ringkasan</a>
    <a href="?page=nilai">Daftar Nilai</a>
    <a href="?page=panduan">Panduan</a>
  </nav>
</header>
<main>
<?php }

function foot(): void { ?>
</main>
<footer>Data contoh, bukan data nilai asli.</footer>
</body>
</html>
<?php }

switch ($page) {
    case 'ringkasan':
        $s = db()->query('SELECT COUNT(*) AS n, SUM(sks) AS sks, COUNT(DISTINCT semester) AS smt FROM courses')->fetch();
        head('Ringkasan Studi'); ?>
        <h1>Ringkasan Studi</h1>
        <div class="cards">
          <div class="card">Total SKS<br><b><?= (int)$s['sks'] ?></b></div>
          <div class="card">Mata kuliah<br><b><?= (int)$s['n'] ?></b></div>
          <div class="card">Semester<br><b><?= (int)$s['smt'] ?></b></div>
        </div>
        <p><a class="btn" href="?page=nilai">Lihat Daftar Nilai</a></p>
        <?php foot(); break;

    case 'nilai':
        $q = trim($_GET['q'] ?? '');
        $sem = (int)($_GET['semester'] ?? 0);
        $sql = 'SELECT * FROM courses WHERE 1=1';
        $p = [];
        if ($q !== '') { $sql .= ' AND (nama LIKE ? OR kode LIKE ?)'; $p[] = "%$q%"; $p[] = "%$q%"; }
        if ($sem > 0) { $sql .= ' AND semester = ?'; $p[] = $sem; }
        $sql .= ' ORDER BY semester, nama';
        $st = db()->prepare($sql); $st->execute($p); $rows = $st->fetchAll();
        head('Daftar Nilai'); ?>
        <h1>Daftar Nilai Mata Kuliah</h1>
        <form method="get" class="filter">
          <input type="hidden" name="page" value="nilai">
          <input type="text" name="q" placeholder="Cari mata kuliah" value="<?= h($q) ?>">
          <select name="semester">
            <option value="0">Semua semester</option>
            <?php for ($i = 1; $i <= 5; $i++): ?>
              <option value="<?= $i ?>"<?= $sem === $i ? ' selected' : '' ?>>Semester <?= $i ?></option>
            <?php endfor; ?>
          </select>
          <button type="submit">Cari</button>
        </form>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Kode</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th><th>Bobot</th><th>Semester</th><th>Tahun</th></tr></thead>
            <tbody>
            <?php if (!$rows): ?>
              <tr><td colspan="7">Tidak ada data.</td></tr>
            <?php endif; ?>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><?= h($r['kode']) ?></td>
                <td><a href="?page=detail&amp;id=<?= (int)$r['id'] ?>"><?= h($r['nama']) ?></a></td>
                <td><?= (int)$r['sks'] ?></td>
                <td><?= h($r['nilai']) ?></td>
                <td><?= number_format((float)$r['bobot'], 1) ?></td>
                <td><?= (int)$r['semester'] ?></td>
                <td><?= (int)$r['tahun'] ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php foot(); break;

    case 'detail':
        $st = db()->prepare('SELECT * FROM courses WHERE id = ?'); $st->execute([(int)($_GET['id'] ?? 0)]); $r = $st->fetch();
        head('Detail Mata Kuliah');
        if (!$r) { echo '<p>Data tidak ditemukan.</p><p><a href="?page=nilai">Kembali</a></p>'; foot(); break; } ?>
        <h1><?= h($r['nama']) ?></h1>
        <div class="card">
          <p>Nilai: <b><?= h($r['nilai']) ?></b></p>
          <p>Kode: <?= h($r['kode']) ?></p>
          <p>SKS: <?= (int)$r['sks'] ?></p>
          <p>Bobot: <?= number_format((float)$r['bobot'], 1) ?></p>
          <p>Semester: <?= (int)$r['semester'] ?></p>
          <p>Tahun: <?= (int)$r['tahun'] ?></p>
        </div>
        <p><a class="btn" href="?page=nilai">Kembali</a></p>
        <?php foot(); break;

    case 'panduan':
        head('Panduan Membaca Nilai'); ?>
        <h1>Panduan Membaca Nilai</h1>
        <ul>
          <li><b>Mata Kuliah</b>: nama mata kuliah yang pernah ditempuh.</li>
          <li><b>SKS</b>: satuan kredit semester.</li>
          <li><b>Nilai</b>: nilai huruf yang diperoleh.</li>
          <li><b>Bobot</b>: angka yang mewakili nilai huruf.</li>
          <li><b>Semester</b>: semester mata kuliah ditempuh.</li>
          <li><b>Tahun</b>: tahun mata kuliah ditempuh.</li>
        </ul>
        <p><a class="btn" href="?page=nilai">Kembali</a></p>
        <?php foot(); break;

    default:
        head('Beranda'); ?>
        <h1>Beranda</h1>
        <div class="card">
          <h2>Hasil Studi</h2>
          <p>Lihat nilai mata kuliah yang sudah ditempuh.</p>
          <a class="btn" href="?page=ringkasan">Lihat Hasil Studi</a>
        </div>
        <?php foot();
}
