<?php
require_once 'core/Alternatif.php';
require_once 'core/Kriteria.php';
require_once 'core/Penilaian.php';

$alternatif = new Alternatif($db);
$kriteria = new Kriteria($db);
$penilaian = new Penilaian($db);

$alternatifs = $alternatif->read()->fetchAll(PDO::FETCH_ASSOC);
$kriterias = $kriteria->read()->fetchAll(PDO::FETCH_ASSOC);
$penilaianMatrix = $penilaian->getMatrix();
?>
<h3>Data Penilaian</h3>
<p>Masukkan nilai untuk setiap alternatif berdasarkan kriteria yang ada.</p>

<div class="card">
    <div class="card-body">
        <form id="formPenilaian">
            <div class="table-responsive">
                <table class="table table-bordered text-center">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th style="width: 15%;">Alternatif</th>
                            <?php foreach ($kriterias as $k) : ?>
                                <th><?= htmlspecialchars($k['nama_kriteria']) ?> (<?= htmlspecialchars($k['kode_kriteria']) ?>)</th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($alternatifs) || empty($kriterias)) : ?>
                            <tr>
                                <td colspan="<?= count($kriterias) + 1 ?>">
                                    <div class="alert alert-warning">Data Alternatif atau Kriteria masih kosong. Silakan isi terlebih dahulu.</div>
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($alternatifs as $a) : ?>
                                <tr>
                                    <td class="text-start fw-bold"><?= htmlspecialchars($a['nama_alternatif']) ?></td>
                                    <?php foreach ($kriterias as $k) :
                                        $nilai = $penilaianMatrix[$a['id_alternatif']][$k['id_kriteria']] ?? '';
                                    ?>
                                        <td>
                                            <input type="number" step="any" class="form-control" name="nilai[<?= $a['id_alternatif'] ?>][<?= $k['id_kriteria'] ?>]" value="<?= htmlspecialchars($nilai) ?>" required>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <?php if (!empty($alternatifs) && !empty($kriterias)) : ?>
            <div class="d-flex justify-content-end">
                 <button type="submit" class="btn btn-primary">Simpan Penilaian</button>
            </div>
            <?php endif; ?>
        </form>
        <div id="response-message" class="mt-3"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formPenilaian');
    
    // Cek apakah elemen form ada di halaman sebelum menambahkan event listener
    if (form) { 
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            formData.append('entity', 'penilaian');
            formData.append('action', 'save');
            const messageDiv = document.getElementById('response-message');

            fetch('ajax/handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    messageDiv.innerHTML = '<div class="alert alert-success">Penilaian berhasil disimpan!</div>';
                } else {
                    messageDiv.innerHTML = `<div class="alert alert-danger">Gagal menyimpan: ${data.message}</div>`;
                }
                // Menghilangkan pesan setelah 3 detik
                setTimeout(() => { messageDiv.innerHTML = ''; }, 3000);
            });
        });
    }
});
</script>