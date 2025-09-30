<?php
/**
 * Fungsi untuk membersihkan input agar aman
 */
function cleanInput(string $input): string
{
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Membuat slug (misal: "Surat Bebas Praktikum" -> "surat-bebas-praktikum")
 */
function slugify(string $text): string
{
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    return $text ?: 'n-a';
}

/**
 * Format tanggal ke Indonesia (YYYY-MM-DD -> 01 Januari 2025)
 */
function formatTanggal(string $tanggal): string
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    $parts = explode('-', $tanggal);
    if (count($parts) !== 3) return $tanggal;

    return intval($parts[2]) . ' ' . $bulan[intval($parts[1])] . ' ' . $parts[0];
}
