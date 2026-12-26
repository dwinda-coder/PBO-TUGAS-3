<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';
wajibLogin();

$model = new Faktur($db);
$faktur = is_string($_GET['no'] ?? null) ? $model->cariById($_GET['no']) : null;
if (!$faktur) {
    header('Location: faktur.php');
    exit;
}

$pembeli = new Pembeli($db);
$pembeli->setNama($faktur['nama_toko_pembeli']);

kepalaCetak('Surat Jalan ' . $faktur['no_faktur']);
?>
<p>Tanggal: <?= e($faktur['tanggal']) ?><br><?= e($pembeli->tampilkanInfo()) ?></p>
<table>
    <tr><th>Barang</th><th>Jumlah</th></tr>
    <?php foreach ($model->detail($faktur['no_faktur']) as $d): ?>
        <tr><td><?= e($d['nama_sparepart']) ?></td><td><?= e($d['jumlah']) ?></td></tr>
    <?php endforeach; ?>
</table>
<p style="display:flex;justify-content:space-between;margin-top:48px"><span>Pengirim<br><br><br>(..................)</span><span>Penerima<br><br><br>(..................)</span></p>
<?php kakiCetak('Surat jalan dicetak'); ?>
