<?php

namespace App\Services;

class DiagnosisRuleMatcher
{
    public function match(array $selectedGejala, array $rules): ?array
    {
        $selected = $this->normalize($selectedGejala);
        $selectedLookup = array_fill_keys($selected, true);

        if ($selectedLookup === []) {
            return null;
        }

        $candidates = $this->walk($this->buildTrie($rules), $selectedLookup);
        $bestRule = null;
        $bestScore = null;

        foreach ($candidates as $candidate) {
            $score = $this->score($candidate, count($selected));

            if ($bestScore === null || $this->isBetter($score, $bestScore)) {
                $bestRule = $candidate['rule'];
                $bestScore = $score;
            }
        }

        return $bestRule;
    }

    private function buildTrie(array $rules): array
    {
        $root = ['token' => '', 'children' => [], 'rules' => []];

        foreach ($rules as $index => $rule) {
            $path = $this->normalize(explode(' ', (string) ($rule['parent'] ?? '')));
            if ($path === []) {
                continue;
            }

            $node =& $root;
            foreach ($path as $token) {
                if (! isset($node['children'][$token])) {
                    $node['children'][$token] = [
                        'token' => $token,
                        'children' => [],
                        'rules' => [],
                    ];
                }
                $node =& $node['children'][$token];
            }
            $node['rules'][] = [
                'rule' => $rule,
                'path' => $path,
                'order' => $index,
            ];
            unset($node);
        }

        return $root;
    }

    private function walk(array $root, array $selectedLookup): array
    {
        $queue = [$root];
        $candidates = [];

        while ($queue !== []) {
            $node = array_shift($queue);

            foreach ($node['rules'] as $candidate) {
                $candidates[] = $candidate;
            }

            foreach ($node['children'] as $child) {
                if (isset($selectedLookup[$child['token']])) {
                    $queue[] = $child;
                }
            }
        }

        return $candidates;
    }

    private function score(array $candidate, int $selectedCount): array
    {
        $rule = $candidate['rule'];

        return [
            'confidence' => count($candidate['path']) / $selectedCount,
            'depth' => count($candidate['path']),
            'akar' => trim((string) ($rule['akar'] ?? '')),
            'keputusan' => (int) ($rule['keputusan'] ?? PHP_INT_MAX),
            'order' => (int) $candidate['order'],
        ];
    }

    private function isBetter(array $candidate, array $current): bool
    {
        if ($candidate['confidence'] !== $current['confidence']) {
            return $candidate['confidence'] > $current['confidence'];
        }
        if ($candidate['depth'] !== $current['depth']) {
            return $candidate['depth'] > $current['depth'];
        }
        if ($candidate['akar'] !== $current['akar']) {
            return $candidate['akar'] < $current['akar'];
        }
        if ($candidate['keputusan'] !== $current['keputusan']) {
            return $candidate['keputusan'] < $current['keputusan'];
        }

        return $candidate['order'] < $current['order'];
    }

    private function normalize(array $values): array
    {
        $values = array_map('strval', $values);
        $values = array_values(array_filter($values, static fn (string $value): bool => $value !== ''));
        $values = array_values(array_unique($values));
        sort($values, SORT_STRING);

        return $values;
    }
}
