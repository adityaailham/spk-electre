<?php
require_once 'core/Electre.php';
$electre = new Electre($db);
$electre->hitung();
$ranking = $electre->ranking;
?>

<h3>Hasil Akhir Perankingan</h3>
<hr>

<?php if (empty($ranking)) : ?>
    <div class="alert alert-danger">Perankingan belum dapat ditampilkan. Pastikan data alternatif, kriteria, dan penilaian sudah lengkap.</div>
<?php else : ?>
<div class="card">
    <div class="card-header">
        <h5>Tabel Perankingan Alternatif</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="bg-primary text-white text-center">
                    <tr>
                        <th>Peringkat</th>
                        <th>Kode</th>
                        <th>Nama Alternatif</th>
                        <th>Skor Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ranking as $item) : ?>
                    <tr class="<?= $item['peringkat'] == 1 ? 'table-success fw-bold' : '' ?>">
                        <td class="text-center"><?= $item['peringkat'] ?></td>
                        <td class="text-center"><?= htmlspecialchars($item['kode_alternatif']) ?></td>
                        <td><?= htmlspecialchars($item['nama_alternatif']) ?></td>
                        <td class="text-center"><?= $item['skor'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="alert alert-info mt-3">
            <h5 class="alert-heading">Kesimpulan</h5>
            <p>Berdasarkan hasil perhitungan menggunakan metode ELECTRE, alternatif terbaik adalah <strong><?= htmlspecialchars($ranking[0]['nama_alternatif']) ?></strong> dengan skor akhir <strong><?= $ranking[0]['skor'] ?></strong>.</p>
        </div>
    </div>
</div>
<?php endif; ?>