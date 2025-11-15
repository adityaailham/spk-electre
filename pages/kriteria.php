<?php
require_once 'core/Kriteria.php';
$kriteria = new Kriteria($db);
$stmt = $kriteria->read();
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Kriteria</h3>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kriteriaModal" onclick="submit_mode('create')">
        Tambah Kriteria
    </button>
</div>

<div class="card">
    <div class="card-body">
        <table class="table table-striped table-bordered">
            <thead class="bg-primary text-white">
                <tr>
                    <th>No</th>
                    <th>Kode Kriteria</th>
                    <th>Nama Kriteria</th>
                    <th>Bobot</th>
                    <th>Tipe</th>
                    <th style="width: 15%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) :
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['kode_kriteria']) ?></td>
                        <td><?= htmlspecialchars($row['nama_kriteria']) ?></td>
                        <td><?= htmlspecialchars($row['bobot']) ?></td>
                        <td><span class="badge bg-<?= $row['tipe'] == 'benefit' ? 'success' : 'danger' ?>"><?= ucfirst($row['tipe']) ?></span></td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="edit_kriteria(<?= $row['id_kriteria'] ?>)">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="delete_kriteria(<?= $row['id_kriteria'] ?>)">Hapus</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="kriteriaModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kriteriaModalLabel">Form Kriteria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="kriteriaForm">
                    <input type="hidden" name="action" id="action_kriteria" value="create">
                    <input type="hidden" name="id_kriteria" id="id_kriteria">
                    <div class="mb-3">
                        <label for="kode_kriteria" class="form-label">Kode Kriteria</label>
                        <input type="text" class="form-control" id="kode_kriteria" name="kode_kriteria" required>
                    </div>
                    <div class="mb-3">
                        <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
                        <input type="text" class="form-control" id="nama_kriteria" name="nama_kriteria" required>
                    </div>
                    <div class="mb-3">
                        <label for="bobot" class="form-label">Bobot</label>
                        <input type="number" step="any" class="form-control" id="bobot" name="bobot" required>
                    </div>
                    <div class="mb-3">
                        <label for="tipe" class="form-label">Tipe</label>
                        <select class="form-select" id="tipe" name="tipe" required>
                            <option value="benefit">Benefit</option>
                            <option value="cost">Cost</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="save_kriteria()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const kriteriaModal = new bootstrap.Modal(document.getElementById('kriteriaModal'));
    const formKriteria = document.getElementById('kriteriaForm');

    window.submit_mode = function(mode) {
        formKriteria.reset();
        document.getElementById('action_kriteria').value = mode;
        document.getElementById('kriteriaModalLabel').innerText = (mode === 'create') ? "Tambah Kriteria" : "Edit Kriteria";
    }

    window.save_kriteria = function() {
        const formData = new FormData(formKriteria);
        formData.append('entity', 'kriteria');

        fetch('ajax/handler.php', { method: 'POST', body: formData })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    kriteriaModal.hide();
                    location.reload();
                } else {
                    alert('Gagal menyimpan data: ' + data.message);
                }
            });
    }

    window.edit_kriteria = function(id) {
        submit_mode('update');
        fetch(`ajax/handler.php?entity=kriteria&action=read_one&id=${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('id_kriteria').value = data.id_kriteria;
                document.getElementById('kode_kriteria').value = data.kode_kriteria;
                document.getElementById('nama_kriteria').value = data.nama_kriteria;
                document.getElementById('bobot').value = data.bobot;
                document.getElementById('tipe').value = data.tipe;
                kriteriaModal.show();
            });
    }

    window.delete_kriteria = function(id) {
        if (confirm('Yakin ingin menghapus data ini?')) {
            const formData = new FormData();
            formData.append('entity', 'kriteria');
            formData.append('action', 'delete');
            formData.append('id', id);
            fetch('ajax/handler.php', { method: 'POST', body: formData })
                .then(response => response.json())
                .then(data => (data.status === 'success') ? location.reload() : alert('Gagal menghapus data: ' + data.message));
        }
    }
});
</script>