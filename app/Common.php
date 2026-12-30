<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the frameworks
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @link: https://codeigniter4.github.io/CodeIgniter4/
 */

if (! function_exists('tanggal_indo')) {
    /**
     * Format a date as an Indonesian long date, e.g. "28 November 2026".
     */
    function tanggal_indo(?string $date, bool $withDay = true): string
    {
        if (empty($date)) {
            return '';
        }

        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return '';
        }

        $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $day = $withDay ? date('d', $timestamp) . ' ' : '';

        return $day . $months[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
    }
}
