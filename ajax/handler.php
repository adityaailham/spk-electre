<?php
header('Content-Type: application/json');

require_once '../config/Database.php';

$db = (new Database())->getConnection();
$entity = $_REQUEST['entity'] ?? '';
$action = $_REQUEST['action'] ?? '';
$response = ['status' => 'error', 'message' => 'Invalid Request'];

switch ($entity) {
    case 'alternatif':
        require_once '../core/Alternatif.php';
        $alternatif = new Alternatif($db);
        switch ($action) {
            case 'create':
                if ($alternatif->create($_POST['kode_alternatif'], $_POST['nama_alternatif'], $_POST['keterangan'])) {
                    $response = ['status' => 'success'];
                } else {
                    $response['message'] = 'Gagal: Kode atau Nama Alternatif sudah digunakan.';
                }
                break;
            case 'read_one':
                echo json_encode($alternatif->readOne($_GET['id']));
                exit;
            case 'update':
                if ($alternatif->update($_POST['id_alternatif'], $_POST['kode_alternatif'], $_POST['nama_alternatif'], $_POST['keterangan'])) {
                    $response = ['status' => 'success'];
                } else {
                    $response['message'] = 'Gagal: Kode atau Nama Alternatif sudah digunakan oleh data lain.';
                }
                break;
            case 'delete':
                 if ($alternatif->delete($_POST['id'])) {
                    $response = ['status' => 'success'];
                } else {
                    $response['message'] = 'Gagal menghapus alternatif.';
                }
                break;
        }
        break;

    case 'kriteria':
        require_once '../core/Kriteria.php';
        $kriteria = new Kriteria($db);
        switch ($action) {
            case 'create':
                if ($kriteria->create($_POST['kode_kriteria'], $_POST['nama_kriteria'], $_POST['bobot'], $_POST['tipe'])) {
                    $response = ['status' => 'success'];
                } else {
                    $response['message'] = 'Gagal: Kode atau Nama Kriteria sudah digunakan.';
                }
                break;
            case 'read_one':
                echo json_encode($kriteria->readOne($_GET['id']));
                exit;
            case 'update':
                if ($kriteria->update($_POST['id_kriteria'], $_POST['kode_kriteria'], $_POST['nama_kriteria'], $_POST['bobot'], $_POST['tipe'])) {
                    $response = ['status' => 'success'];
                } else {
                    $response['message'] = 'Gagal: Kode atau Nama Kriteria sudah digunakan oleh data lain.';
                }
                break;
            case 'delete':
                 if ($kriteria->delete($_POST['id'])) {
                    $response = ['status' => 'success'];
                } else {
                    $response['message'] = 'Gagal menghapus kriteria.';
                }
                break;
        }
        break;

    case 'penilaian':
        require_once '../core/Penilaian.php';
        $penilaian = new Penilaian($db);
        switch($action) {
            case 'save':
                $success = true;
                if (isset($_POST['nilai'])) {
                    foreach ($_POST['nilai'] as $id_alternatif => $kriteria_data) {
                        foreach ($kriteria_data as $id_kriteria => $nilai) {
                            if (!$penilaian->update($id_alternatif, $id_kriteria, floatval($nilai))) {
                                $success = false;
                            }
                        }
                    }
                }
                if ($success) {
                    $response = ['status' => 'success'];
                } else {
                    $response['message'] = 'Gagal menyimpan sebagian atau seluruh data penilaian.';
                }
                break;
        }
        break;
}

echo json_encode($response);
?>