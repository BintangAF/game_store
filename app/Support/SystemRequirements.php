<?php

namespace App\Support;

class SystemRequirements
{
    private const RECOMMENDED = ['recommended', 'rekomendasi', 'direkomendasikan'];

    /**
     * @return array{minimum: list<array{label: string, value: string}>, recommended: list<array{label: string, value: string}>, split: bool}
     */
    public static function parse(?string $text): array
    {
        $columns = ['minimum' => [], 'recommended' => []];
        $hasHeader = false;
        $current = 'minimum';
        $last = null;

        $header = '/^(minimum|minimal|recommended|rekomendasi|direkomendasikan)\s*(?::\s*(.*))?$/iu';

        foreach (preg_split('/\R/u', trim((string) $text)) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            if (preg_match($header, $line, $m)) {
                $hasHeader = true;
                $current = in_array(mb_strtolower($m[1]), self::RECOMMENDED, true) ? 'recommended' : 'minimum';
                $last = null;
                $line = trim($m[2] ?? '');
                if ($line === '') {
                    continue;
                }
            }

            if (preg_match('/^([^:]{1,40}):\s*(.*)$/u', $line, $m)) {
                $columns[$current][] = ['label' => trim($m[1]), 'value' => trim($m[2])];
                $last = count($columns[$current]) - 1;
            } elseif ($last !== null) {
                $columns[$current][$last]['value'] = trim($columns[$current][$last]['value'].' '.$line);
            } else {
                $columns[$current][] = ['label' => '', 'value' => $line];
            }
        }

        return [
            'minimum' => $columns['minimum'],
            'recommended' => $columns['recommended'],
            'split' => $hasHeader && $columns['recommended'] !== [],
        ];
    }
}
