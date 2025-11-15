<?php
class Electre
{
    private $conn;

    // Properti untuk menyimpan data dan hasil
    public $alternatifs = [], $kriterias = [], $matriksKeputusan = [];
    public $matriksNormalisasi = [], $matriksTerbobot = [];
    public $matriksConcordance = [], $matriksDiscordance = [];
    public $concordanceThreshold, $discordanceThreshold;
    public $matriksDominanConcordance = [], $matriksDominanDiscordance = [];
    public $matriksAgregat = [], $ranking = [];
    private $concordanceSets = [], $discordanceSets = [];

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function hitung()
    {
        $this->loadData();
        if (empty($this->matriksKeputusan)) return;

        $this->normalisasi();
        $this->pembobotan();
        $this->tentukanHimpunan();
        $this->hitungMatriksConcordanceDiscordance();
        $this->hitungMatriksDominan();
        $this->agregasi();
        $this->buatRanking();
    }
    
    private function loadData()
    {
        $stmt = $this->conn->query("SELECT * FROM alternatif ORDER BY id_alternatif");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) $this->alternatifs[$row['id_alternatif']] = $row;

        $stmt = $this->conn->query("SELECT * FROM kriteria ORDER BY id_kriteria");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) $this->kriterias[$row['id_kriteria']] = $row;
        
        $stmt = $this->conn->query("SELECT * FROM penilaian");
        $penilaian_raw = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
             $penilaian_raw[$row['id_alternatif']][$row['id_kriteria']] = $row['nilai'];
        }

        foreach ($this->alternatifs as $id_a => $alt) {
            foreach ($this->kriterias as $id_k => $kri) {
                $this->matriksKeputusan[$id_a][$id_k] = $penilaian_raw[$id_a][$id_k] ?? 0;
            }
        }
    }

    private function normalisasi() {
        foreach (array_keys($this->kriterias) as $id_k) {
            $sum_of_squares = array_sum(array_map(function($id_a) use ($id_k) {
                return pow($this->matriksKeputusan[$id_a][$id_k], 2);
            }, array_keys($this->alternatifs)));
            
            $pembagi = $sum_of_squares > 0 ? sqrt($sum_of_squares) : 1;

            foreach (array_keys($this->alternatifs) as $id_a) {
                $this->matriksNormalisasi[$id_a][$id_k] = $this->matriksKeputusan[$id_a][$id_k] / $pembagi;
            }
        }
    }

    private function pembobotan() {
        foreach (array_keys($this->alternatifs) as $id_a) {
            foreach ($this->kriterias as $id_k => $k) {
                $this->matriksTerbobot[$id_a][$id_k] = $this->matriksNormalisasi[$id_a][$id_k] * $k['bobot'];
            }
        }
    }

    private function tentukanHimpunan() {
        $alt_ids = array_keys($this->alternatifs);
        
        foreach ($alt_ids as $k_id) {
            foreach ($alt_ids as $l_id) {
                if ($k_id === $l_id) continue;
                
                $this->concordanceSets[$k_id][$l_id] = [];
                $this->discordanceSets[$k_id][$l_id] = [];

                foreach ($this->kriterias as $j_id => $kriteria) {
                    $v_kj = $this->matriksTerbobot[$k_id][$j_id];
                    $v_lj = $this->matriksTerbobot[$l_id][$j_id];
                    
                    $is_concordant = ($kriteria['tipe'] == 'benefit') ? ($v_kj >= $v_lj) : ($v_kj <= $v_lj);

                    if ($is_concordant) {
                        $this->concordanceSets[$k_id][$l_id][] = $j_id;
                    } else {
                        $this->discordanceSets[$k_id][$l_id][] = $j_id;
                    }
                }
            }
        }
    }

    private function hitungMatriksConcordanceDiscordance() {
        $alt_ids = array_keys($this->alternatifs);
        $total_bobot = array_sum(array_column($this->kriterias, 'bobot'));
        if ($total_bobot == 0) $total_bobot = 1;

        foreach ($alt_ids as $k_id) {
            foreach ($alt_ids as $l_id) {
                if ($k_id === $l_id) continue;
                
                // Concordance
                $bobot_sum = array_reduce($this->concordanceSets[$k_id][$l_id], function($carry, $kriteria_id) {
                    return $carry + $this->kriterias[$kriteria_id]['bobot'];
                }, 0);
                $this->matriksConcordance[$k_id][$l_id] = $bobot_sum / $total_bobot;

                // Discordance
                $max_pembilang = 0;
                if (!empty($this->discordanceSets[$k_id][$l_id])) {
                    $max_pembilang = max(array_map(function($kriteria_id) use ($k_id, $l_id) {
                        return abs($this->matriksTerbobot[$k_id][$kriteria_id] - $this->matriksTerbobot[$l_id][$kriteria_id]);
                    }, $this->discordanceSets[$k_id][$l_id]));
                }
                
                $max_penyebut = max(array_map(function($kriteria_id) use ($k_id, $l_id) {
                    return abs($this->matriksTerbobot[$k_id][$kriteria_id] - $this->matriksTerbobot[$l_id][$kriteria_id]);
                }, array_keys($this->kriterias)));

                $this->matriksDiscordance[$k_id][$l_id] = ($max_penyebut > 0) ? $max_pembilang / $max_penyebut : 0;
            }
        }
    }

    private function hitungMatriksDominan() {
        $all_concordance_values = [];
        foreach ($this->matriksConcordance as $row) $all_concordance_values = array_merge($all_concordance_values, array_values($row));
        $this->concordanceThreshold = !empty($all_concordance_values) ? array_sum($all_concordance_values) / count($all_concordance_values) : 0;
        
        $all_discordance_values = [];
        foreach ($this->matriksDiscordance as $row) $all_discordance_values = array_merge($all_discordance_values, array_values($row));
        $this->discordanceThreshold = !empty($all_discordance_values) ? array_sum($all_discordance_values) / count($all_discordance_values) : 0;

        foreach (array_keys($this->alternatifs) as $k) {
            foreach (array_keys($this->alternatifs) as $l) {
                if ($k === $l) continue;
                $this->matriksDominanConcordance[$k][$l] = ($this->matriksConcordance[$k][$l] >= $this->concordanceThreshold) ? 1 : 0;
                $this->matriksDominanDiscordance[$k][$l] = ($this->matriksDiscordance[$k][$l] < $this->discordanceThreshold) ? 1 : 0;
            }
        }
    }

    private function agregasi() {
        foreach (array_keys($this->alternatifs) as $k) {
            foreach (array_keys($this->alternatifs) as $l) {
                 if ($k === $l) continue;
                $this->matriksAgregat[$k][$l] = ($this->matriksDominanConcordance[$k][$l] ?? 0) * ($this->matriksDominanDiscordance[$k][$l] ?? 0);
            }
        }
    }

    private function buatRanking() {
        $scores = array_fill_keys(array_keys($this->alternatifs), 0);
        foreach ($this->matriksAgregat as $k => $row) {
            foreach ($row as $l => $val) {
                if ($val == 1) {
                    $scores[$k]++;
                    $scores[$l]--;
                }
            }
        }
        arsort($scores);
        
        $rank = 0; $prev_score = null; $counter = 1;
        foreach ($scores as $id_a => $score) {
            if ($score !== $prev_score) $rank = $counter;
            
            $this->ranking[] = [
                'id_alternatif' => $id_a,
                'nama_alternatif' => $this->alternatifs[$id_a]['nama_alternatif'],
                'kode_alternatif' => $this->alternatifs[$id_a]['kode_alternatif'],
                'skor' => $score,
                'peringkat' => $rank
            ];
            $prev_score = $score;
            $counter++;
        }
    }
}
?>