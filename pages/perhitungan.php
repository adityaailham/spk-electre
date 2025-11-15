<?php
require_once 'core/Electre.php';
$electre = new Electre($db);
$electre->hitung();

function print_matrix($title, $matrix, $alternatifs, $kriterias, $precision = 3) {
    echo '<div class="card mb-4">';
    echo '<div class="card-header"><h5>' . $title . '</h5></div>';
    echo '<div class="card-body"><div class="table-responsive">';
    echo '<table class="table table-bordered text-center">';
    echo '<thead class="table-light">';
    echo '<tr><th>Alternatif</th>';
    foreach ($kriterias as $k) {
        echo '<th>' . htmlspecialchars($k['kode_kriteria']) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($alternatifs as $id_a => $a) {
        echo '<tr><td class="fw-bold">' . htmlspecialchars($a['kode_alternatif']) . '</td>';
        foreach ($kriterias as $id_k => $k) {
            $value = $matrix[$id_a][$id_k] ?? '-';
            echo '<td>' . (is_numeric($value) ? round($value, $precision) : $value) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div></div></div>';
}

function print_comparison_matrix($title, $matrix, $alternatifs, $precision = 3) {
     echo '<div class="card mb-4">';
    echo '<div class="card-header"><h5>' . $title . '</h5></div>';
    echo '<div class="card-body"><div class="table-responsive">';
    echo '<table class="table table-bordered text-center">';
    echo '<thead class="table-light">';
    echo '<tr><th>A_k \ A_l</th>';
    foreach ($alternatifs as $a) {
        echo '<th>' . htmlspecialchars($a['kode_alternatif']) . '</th>';
    }
    echo '</tr></thead><tbody>';
    foreach ($alternatifs as $id_k => $a_k) {
        echo '<tr><td class="fw-bold">' . htmlspecialchars($a_k['kode_alternatif']) . '</td>';
        foreach ($alternatifs as $id_l => $a_l) {
            $value = ($id_k === $id_l) ? '-' : ($matrix[$id_k][$id_l] ?? 'N/A');
            echo '<td>' . (is_numeric($value) ? round($value, $precision) : $value) . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div></div></div>';
}
?>

<h3>Proses Perhitungan Metode ELECTRE</h3>
<hr>

<?php if (empty($electre->matriksKeputusan)) : ?>
    <div class="alert alert-danger">Belum ada data penilaian yang bisa dihitung. Silakan lengkapi data pada menu Penilaian.</div>
<?php else: ?>
    <?php print_matrix('1. Matriks Keputusan (X)', $electre->matriksKeputusan, $electre->alternatifs, $electre->kriterias); ?>

    <?php print_matrix('2. Matriks Normalisasi (R)', $electre->matriksNormalisasi, $electre->alternatifs, $electre->kriterias); ?>
    
    <?php print_matrix('3. Matriks Normalisasi Terbobot (V)', $electre->matriksTerbobot, $electre->alternatifs, $electre->kriterias); ?>

    <?php print_comparison_matrix('4. Matriks Concordance (C)', $electre->matriksConcordance, $electre->alternatifs); ?>
    <p>Threshold Concordance (c&#772;): <strong><?= round($electre->concordanceThreshold, 3) ?></strong></p>
    
    <?php print_comparison_matrix('5. Matriks Discordance (D)', $electre->matriksDiscordance, $electre->alternatifs); ?>
    <p>Threshold Discordance (d&#772;): <strong><?= round($electre->discordanceThreshold, 3) ?></strong></p>

    <?php print_comparison_matrix('6. Matriks Dominan Concordance (F)', $electre->matriksDominanConcordance, $electre->alternatifs, 0); ?>
    <?php print_comparison_matrix('7. Matriks Dominan Discordance (G)', $electre->matriksDominanDiscordance, $electre->alternatifs, 0); ?>
    
    <?php print_comparison_matrix('8. Matriks Agregat Dominan (E)', $electre->matriksAgregat, $electre->alternatifs, 0); ?>

<?php endif; ?>