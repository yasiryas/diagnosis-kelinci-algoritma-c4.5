<?php

namespace App\Controllers;

use App\Models\miningModel;
use App\Services\C45Calculator;

class Mining extends BaseController
{
    protected $db;
    protected $miningModel;
    protected $calculator;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->miningModel = new miningModel();
        $this->calculator = new C45Calculator();
    }

    public function hitung()
    {
        $dataset = $this->buildDataset();
        $atributCount = count($this->calculator->getAttributeCategories($dataset['instances']));
        $calc = $this->calculator->calculate($dataset['instances']);

        $data = [
            'title' => 'Data Mining - Perhitungan C4.5',
            'atributCount' => $atributCount,
            'jumlahkasus' => count($dataset['instances']),
            'instances' => $dataset['instances'],
            'gejalaInfo' => $dataset['gejalaInfo'],
            'penyakitInfo' => $dataset['penyakitInfo'],
            'calc' => $calc,
            'selectedAttribute' => $this->calculator->chooseBestAttribute($calc['attributes']),
        ];

        return view('admin/hasilmining', $data);
    }

    public function mining()
    {
        $this->db->transStart();
        $this->miningModel->clearDecisionTree();

        if ($this->db->table('mining_sample')->countAllResults() === 0
            && $this->miningModel->countDataSample() > 0) {
            $this->miningModel->startMiningSample();
        }

        $dataset = $this->buildDataset();
        $instances = $dataset['instances'];
        $attributes = $this->calculator->getAttributeCategories($instances);

        $tree = $this->calculator->buildTree($instances, $attributes);
        $this->saveTree($tree, $dataset);

        $this->storeRootCalculations($instances);
        $this->db->transComplete();

        if ($this->request->isAJAX()) {
            return $this->ajaxResponse(['message' => 'Pohon keputusan berhasil dibuat']);
        }

        return redirect()->to('/admin/decisiontree');
    }

    public function kosong()
    {
        $this->db->transStart();
        $this->miningModel->clearDecisionTree();
        $this->miningModel->clearMiningSample();
        $this->miningModel->startMiningSample();
        $this->db->transComplete();

        if ($this->request->isAJAX()) {
            return $this->ajaxResponse(['message' => 'Data sample berhasil dikosongkan']);
        }

        return redirect()->to('/admin/datasample');
    }

    private function buildDataset(): array
    {
        $rows = $this->db->query(
            "SELECT s.id_sample, s.id_gejala, s.id_penyakit, g.kategori, g.gejala, p.penyakit
             FROM mining_sample s
             JOIN data_gejala g ON s.id_gejala = g.id_gejala
             JOIN data_penyakit p ON s.id_penyakit = p.id_penyakit
             ORDER BY s.id_penyakit, s.id_sample"
        )->getResultArray();

        $gejalaInfo = [];
        $penyakitInfo = [];
        $byPenyakit = [];
        foreach ($rows as $r) {
            $kategori = trim($r['kategori']);
            $gejalaInfo[$r['id_gejala']] = [
                'id_gejala' => $r['id_gejala'],
                'kategori' => $kategori,
                'gejala' => $r['gejala'],
                'label' => $kategori . ' ' . $r['gejala'],
            ];
            $penyakitInfo[$r['id_penyakit']] = $r['penyakit'];
            $byPenyakit[$r['id_penyakit']]['attrs'][$kategori][$r['id_gejala']] =
                ($byPenyakit[$r['id_penyakit']]['attrs'][$kategori][$r['id_gejala']] ?? 0) + 1;
        }

        $instances = [];
        foreach ($byPenyakit as $pid => $info) {
            $n = $this->countCasesForPenyakit($info['attrs']);
            $attrAssignments = [];
            foreach ($info['attrs'] as $kategori => $values) {
                $assign = [];
                foreach ($values as $gid => $count) {
                    for ($i = 0; $i < $count; $i++) {
                        $assign[] = $gid;
                    }
                }
                while (count($assign) < $n) {
                    $assign[] = null;
                }
                $attrAssignments[$kategori] = $assign;
            }
            for ($i = 0; $i < $n; $i++) {
                $inst = ['penyakit' => (int) $pid, 'attrs' => []];
                foreach ($attrAssignments as $kategori => $assign) {
                    $inst['attrs'][$kategori] = $assign[$i];
                }
                $instances[] = $inst;
            }
        }

        return [
            'instances' => $instances,
            'gejalaInfo' => $gejalaInfo,
            'penyakitInfo' => $penyakitInfo,
        ];
    }

    private function countCasesForPenyakit(array $attrs): int
    {
        $n = 0;
        foreach ($attrs as $values) {
            $n = max($n, array_sum($values));
        }
        return $n;
    }

    private function saveTree(array $tree, array $dataset): void
    {
        $this->persistNode($tree, [], []);
    }

    private function persistNode(array $node, array $parentIds, array $detailParts): void
    {
        if ($node['type'] === 'leaf') {
            if (empty($parentIds)) {
                return;
            }
            $this->db->query(
                "INSERT INTO decision_tree (id, parent, detail, akar, keputusan) VALUES (NULL, ?, ?, ?, ?)",
                [
                    implode(' ', $parentIds),
                    implode(' dan ', $detailParts),
                    $this->lastCategory($detailParts),
                    $node['penyakit'],
                ]
            );
            return;
        }

        foreach ($node['branches'] as $gid => $child) {
            if ($gid === C45Calculator::UNKNOWN_BRANCH) {
                continue;
            }

            $gejalaInfo = $this->getGejalaInfo((int) $gid);
            $newParentIds = array_merge($parentIds, [(int) $gid]);
            $newDetailParts = array_merge($detailParts, [$gejalaInfo['label']]);
            $this->persistNode($child, $newParentIds, $newDetailParts);
        }
    }

    private function getGejalaInfo(int $gid): array
    {
        static $cache = [];
        if (isset($cache[$gid])) {
            return $cache[$gid];
        }
        $row = $this->db->query(
            "SELECT id_gejala, kategori, gejala FROM data_gejala WHERE id_gejala = ?",
            [$gid]
        )->getRowArray();
        $kategori = trim($row['kategori'] ?? '');
        $cache[$gid] = [
            'id_gejala' => $gid,
            'kategori' => $kategori,
            'gejala' => $row['gejala'] ?? '',
            'label' => $kategori . ' ' . ($row['gejala'] ?? ''),
        ];
        return $cache[$gid];
    }

    private function lastCategory(array $detailParts): string
    {
        if (empty($detailParts)) {
            return '';
        }
        $last = end($detailParts);
        $parts = explode(' ', $last, 2);
        return $parts[0] ?? $last;
    }

    private function storeRootCalculations(array $instances): void
    {
        $this->miningModel->clearEntropy();
        $this->miningModel->clearGain();
        $this->miningModel->clearGainRatio();
        $this->miningModel->clearMiningGain();
        $this->miningModel->clearMiningSplitInfo();
        $this->miningModel->clearMiningEntropy();
        $this->miningModel->clearMiningKasus();

        $calc = $this->calculator->calculate($instances);
        foreach ($calc['attributes'] as $attr => $info) {
            $this->db->query("INSERT INTO gain (id, kategori, gain) VALUES (NULL, ?, ?)", [$attr, $info['gain']]);
            $this->db->query("INSERT INTO gain_ratio (id, kategori, gain_ratio) VALUES (NULL, ?, ?)", [$attr, $info['gainRatio']]);
            foreach ($info['values'] as $gid => $vinfo) {
                if (!ctype_digit((string) $gid)) {
                    continue;
                }

                $this->db->query("INSERT INTO entropy (id, id_gejala, entropy) VALUES (NULL, ?, ?)", [$gid, $vinfo['entropy']]);
            }
        }
    }
}
