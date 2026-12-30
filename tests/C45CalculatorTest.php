<?php

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

final class C45CalculatorTest
{
    public function testMissingValuesUseTotalInstanceDenominator(): void
    {
        $calculator = new App\Services\C45Calculator();
        $instances = [
            ['penyakit' => 1, 'attrs' => ['B' => null]],
            ['penyakit' => 1, 'attrs' => ['B' => 2]],
            ['penyakit' => 2, 'attrs' => ['B' => 2]],
        ];

        $result = $calculator->calculate($instances, ['B']);
        $attribute = $result['attributes']['B'];

        expectTrue($attribute['gain'] > 0, 'Nilai null harus ikut dihitung sebagai cabang.');
        expectSame(3, array_sum(array_column($attribute['values'], 'count')), 'Semua instance harus tercakup.');
        expectSame(1, $attribute['values'][App\Services\C45Calculator::UNKNOWN_BRANCH]['count'], 'Cabang unknown harus berisi instance tanpa nilai.');
    }

    public function testChoosesHighestGainRatioAmongAboveAverageGains(): void
    {
        $calculator = new App\Services\C45Calculator();
        $attributes = [
            'A' => ['gain' => 0.9, 'gainRatio' => 0.25, 'values' => [1 => ['count' => 2]]],
            'B' => ['gain' => 0.1, 'gainRatio' => 0.5, 'values' => [2 => ['count' => 1]]],
        ];

        expectSame('A', $calculator->chooseBestAttribute($attributes), 'Gain di bawah rata-rata harus dibuang.');
    }

    public function testBuildTreeKeepsInstancesWithMissingAttribute(): void
    {
        $calculator = new App\Services\C45Calculator();
        $instances = [
            ['penyakit' => 1, 'attrs' => ['B' => null]],
            ['penyakit' => 1, 'attrs' => ['B' => 2]],
            ['penyakit' => 2, 'attrs' => ['B' => 2]],
        ];

        $tree = $calculator->buildTree($instances, ['B']);

        expectSame(1, $tree['branches'][App\Services\C45Calculator::UNKNOWN_BRANCH]['penyakit'], 'Cabang unknown harus tetap menghasilkan daun.');
        expectSame(1, $tree['branches'][2]['penyakit'], 'Tie mayoritas harus memilih kelas terkecil.');
    }

    public function testLeafTieUsesSmallestClassId(): void
    {
        $calculator = new App\Services\C45Calculator();

        $tree = $calculator->buildTree([
            ['penyakit' => 3, 'attrs' => []],
            ['penyakit' => 2, 'attrs' => []],
        ], []);

        expectSame(2, $tree['penyakit'], 'Tie harus deterministik.');
    }
}
