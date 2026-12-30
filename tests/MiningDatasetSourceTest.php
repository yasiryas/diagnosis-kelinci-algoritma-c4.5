<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

final class MiningDatasetSourceTest
{
    public function testDatasetIsBuiltFromMiningSample(): void
    {
        $source = (string) file_get_contents(APP_ROOT . '/app/Controllers/Mining.php');
        $start = strpos($source, 'private function buildDataset');
        $end = strpos($source, 'private function countCasesForPenyakit', $start);
        $body = substr($source, $start, $end - $start);

        expectTrue(strpos($body, 'FROM mining_sample') !== false, 'Dataset mining harus berasal dari mining_sample.');
    }

    public function testMiningKeepsMiningSampleIntact(): void
    {
        $source = (string) file_get_contents(APP_ROOT . '/app/Controllers/Mining.php');
        $start = strpos($source, 'public function mining()');
        $end = strpos($source, 'public function kosong()', $start);
        $body = substr($source, $start, $end - $start);

        expectTrue(strpos($body, 'clearMiningSample()') === false, 'Proses mining tidak boleh mengosongkan mining_sample.');
    }

    public function testMiningSeedsSampleWhenWorkingCopyIsEmpty(): void
    {
        $source = (string) file_get_contents(APP_ROOT . '/app/Controllers/Mining.php');
        $start = strpos($source, 'public function mining()');
        $end = strpos($source, 'public function kosong()', $start);
        $body = substr($source, $start, $end - $start);

        expectTrue(strpos($body, 'startMiningSample()') !== false, 'mining_sample kosong harus diisi dari data_sample.');
    }

    public function testMiningDelegatesC45Calculation(): void
    {
        $source = (string) file_get_contents(APP_ROOT . '/app/Controllers/Mining.php');

        expectTrue(strpos($source, '$this->calculator->calculate(') !== false, 'Controller harus memakai C45Calculator.');
        expectTrue(strpos($source, '$this->calculator->buildTree(') !== false, 'Controller harus memakai C45Calculator untuk pohon.');
        expectTrue(strpos($source, 'private function calculateC45(') === false, 'Logika C4.5 duplikat harus dihapus.');
        expectTrue(strpos($source, 'private function buildTree(') === false, 'Logika pohon duplikat harus dihapus.');
    }
}
