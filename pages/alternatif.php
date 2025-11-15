<?php
require_once 'core/Alternatif.php';
$alternatif = new Alternatif($db);
$stmt = $alternatif->read();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Alternatif</h3>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#alternatifModal" onclick="submit_mode('create')">
        Tambah Alternatif
    </button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    <th>No</th>
                    <th>Kode Alternatif</th>
                    <th>Nama Alternatif</th>
                    <th>Keterangan</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody id="alternatif-data">
                <?php
                $no = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) :
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['kode_alternatif']) ?></td>
                        <td><?= htmlspecialchars($row['nama_alternatif']) ?></td>
                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="edit_alternatif(<?= $row['id_alternatif'] ?>)">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="delete_alternatif(<?= $row['id_alternatif'] ?>)">Hapus</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="alternatifModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="alternatifModalLabel">Form Alternatif</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="alternatifForm">
                    <input type="hidden" name="action" id="action" value="create">
                    <input type="hidden" name="id_alternatif" id="id_alternatif">
                    <div class="mb-3">
                        <label for="kode_alternatif" class="form-label">Kode Alternatif</label>
                        <input type="text" class="form-control" id="kode_alternatif" name="kode_alternatif" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama_alternatif" class="form-label">Nama Alternatif</label>
                        <input type="text" class="form-control" id="nama_alternatif" name="nama_alternatif" required>
                    </div>
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="save_alternatif()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const alternatifModal = new bootstrap.Modal(document.getElementById('alternatifModal'));
    const form = document.getElementById('alternatifForm');

    window.submit_mode = function(mode) {
        form.reset();
        document.getElementById('action').value = mode;
        if (mode === 'create') {
            document.getElementById('alternatifModalLabel').innerText = "Tambah Alternatif";
        }
    }

    window.save_alternatif = function() {
        const formData = new FormData(form);
        formData.append('entity', 'alternatif');

        fetch('ajax/handler.php', {
            method: 'POST',
            body: formData
        }).then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                alternatifModal.hide();
                location.reload();
            } else {
                alert('Gagal menyimpan data: ' + data.message);
            }
        });
    }

    window.edit_alternatif = function(id) {
        submit_mode('update');
        document.getElementById('alternatifModalLabel').innerText = "Edit Alternatif";

        fetch(`ajax/handler.php?entity=alternatif&action=read_one&id=${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('id_alternatif').value = data.id_alternatif;
                document.getElementById('kode_alternatif').value = data.kode_alternatif;
                document.getElementById('nama_alternatif').value = data.nama_alternatif;
                document.getElementById('keterangan').value = data.keterangan;
                alternatifModal.show();
            });
    }

    window.delete_alternatif = function(id) {
        if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            const formData = new FormData();
            formData.append('entity', 'alternatif');
            formData.append('action', 'delete');
            formData.append('id', id);

            fetch('ajax/handler.php', {
                method: 'POST',
                body: formData
            }).then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    location.reload();
                } else {
                    alert('Gagal menghapus data: ' + data.message);
                }
            });
        }
    }
});
</script>