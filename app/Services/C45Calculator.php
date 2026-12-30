<?php

declare(strict_types=1);

namespace App\Services;

final class C45Calculator
{
    public const UNKNOWN_BRANCH = '__unknown__';

    public function calculate(array $instances, ?array $attributes = null): array
    {
        if ($attributes === null) {
            $attributes = $this->getAttributeCategories($instances);
        }

        $totalEntropy = $this->entropy($instances);
        $total = count($instances);
        $result = [
            'totalEntropy' => $totalEntropy,
            'total' => $total,
            'distribution' => $this->classDistribution($instances),
            'attributes' => [],
        ];

        foreach ($attributes as $attr) {
            $groups = [];
            foreach ($instances as $inst) {
                $groups[$this->valueKey($inst['attrs'][$attr] ?? null)][] = $inst;
            }

            if (count($groups) <= 1) {
                $result['attributes'][$attr] = $this->emptyAttributeResult($totalEntropy);
                continue;
            }

            $info = 0.0;
            $splitInfo = 0.0;
            $values = [];
            foreach ($groups as $key => $subset) {
                $subsetCount = count($subset);
                $p = $total > 0 ? $subsetCount / $total : 0.0;
                $subsetEntropy = $this->entropy($subset);
                $info += $p * $subsetEntropy;
                if ($p > 0) {
                    $splitInfo -= $p * log($p, 2);
                }
                $values[$key] = [
                    'count' => $subsetCount,
                    'entropy' => $subsetEntropy,
                    'distribution' => $this->classDistribution($subset),
                ];
            }

            $gain = $totalEntropy - $info;
            $result['attributes'][$attr] = [
                'gain' => $gain,
                'splitInfo' => $splitInfo,
                'gainRatio' => (new GainRatioCalculator())->divide($gain, $splitInfo),
                'info' => $info,
                'values' => $values,
            ];
        }

        return $result;
    }

    public function getAttributeCategories(array $instances): array
    {
        $categories = [];
        foreach ($instances as $inst) {
            foreach ($inst['attrs'] ?? [] as $category => $value) {
                if ($value !== null) {
                    $categories[$category] = true;
                }
            }
        }

        $names = array_keys($categories);
        sort($names, SORT_STRING);

        return $names;
    }

    public function chooseBestAttribute(array $attributes): ?string
    {
        $gains = [];
        foreach ($attributes as $attr => $info) {
            if (! empty($info['values'])) {
                $gains[$attr] = (float) $info['gain'];
            }
        }

        if ($gains === []) {
            return null;
        }

        $averageGain = array_sum($gains) / count($gains);
        $bestAttribute = null;
        $bestGain = 0.0;
        $bestRatio = 0.0;

        foreach ($gains as $attr => $gain) {
            if ($gain < $averageGain) {
                continue;
            }

            $ratio = (float) $attributes[$attr]['gainRatio'];
            if ($bestAttribute !== null
                && ($ratio < $bestRatio || ($ratio === $bestRatio && ($gain < $bestGain || ($gain === $bestGain && (string) $attr >= $bestAttribute))))) {
                continue;
            }

            $bestAttribute = (string) $attr;
            $bestGain = $gain;
            $bestRatio = $ratio;
        }

        return $bestAttribute;
    }

    public function buildTree(array $instances, array $attributes, ?int $fallbackMajority = null): array
    {
        $distribution = $this->classDistribution($instances);
        $majority = $this->majority($distribution, $fallbackMajority);

        if (count($distribution) === 1) {
            return $this->leaf((int) array_key_first($distribution));
        }

        if ($instances === [] || $attributes === []) {
            return $this->leaf($majority);
        }

        $calc = $this->calculate($instances, $attributes);
        $bestAttribute = $this->chooseBestAttribute($calc['attributes']);

        if ($bestAttribute === null || $calc['attributes'][$bestAttribute]['gain'] <= 0) {
            return $this->leaf($majority);
        }

        $node = [
            'type' => 'node',
            'attribute' => $bestAttribute,
            'majority' => $majority,
            'branches' => [],
        ];
        $remaining = array_values(array_filter(
            $attributes,
            static fn (string $attr): bool => $attr !== $bestAttribute
        ));

        foreach ($calc['attributes'][$bestAttribute]['values'] as $key => $info) {
            $subset = [];
            foreach ($instances as $inst) {
                if ($this->valueKey($inst['attrs'][$bestAttribute] ?? null) === (string) $key) {
                    $subset[] = $inst;
                }
            }
            $node['branches'][$key] = $this->buildTree($subset, $remaining, $majority);
        }

        return $node;
    }

    private function valueKey($value): string
    {
        return $value === null ? self::UNKNOWN_BRANCH : (string) $value;
    }

    private function entropy(array $instances): float
    {
        $total = count($instances);
        if ($total === 0) {
            return 0.0;
        }

        $entropy = 0.0;
        foreach ($this->classDistribution($instances) as $count) {
            $p = $count / $total;
            if ($p > 0) {
                $entropy -= $p * log($p, 2);
            }
        }

        return $entropy;
    }

    private function classDistribution(array $instances): array
    {
        $distribution = [];
        foreach ($instances as $inst) {
            $class = (int) $inst['penyakit'];
            $distribution[$class] = ($distribution[$class] ?? 0) + 1;
        }

        return $distribution;
    }

    private function majority(array $distribution, ?int $fallback): int
    {
        if ($distribution === []) {
            return $fallback ?? 0;
        }

        $counts = array_values($distribution);
        $top = max($counts);
        $candidates = array_keys($distribution, $top, true);

        return (int) min($candidates);
    }

    private function leaf(int $class): array
    {
        return ['type' => 'leaf', 'penyakit' => $class];
    }

    private function emptyAttributeResult(float $entropy): array
    {
        return [
            'gain' => 0.0,
            'splitInfo' => 0.0,
            'gainRatio' => 0.0,
            'info' => $entropy,
            'values' => [],
        ];
    }
}
