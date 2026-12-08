<?php

/**
 * Escape string untuk mencegah XSS saat ditampilkan di HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Menyimpan atau mengambil pesan flash dari session (untuk pola POST-Redirect-GET).
 * - Panggil flash('success', 'Pesan') untuk menyimpan pesan.
 * - Panggil flash() tanpa argumen untuk mengambil sekaligus menghapus pesan.
 *
 * @return array{type: string, message: string}|null
 */
function flash(?string $type = null, ?string $message = null): ?array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if ($type !== null && $message !== null) {
        $_SESSION['flash'] = [
            'type'    => $type,
            'message' => $message,
        ];
        return null;
    }

    if ($type === null && $message === null && isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }

    return null;
}

/**
 * Mengarahkan browser ke URL tujuan dan menghentikan eksekusi skrip.
 */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Memformat tanggal (YYYY-MM-DD) ke format Indonesia, mis. "08 Desember 2026".
 * Jika $denganHari bernilai true, diawali nama hari, mis. "Selasa, 08 Desember 2026".
 */
function formatTanggal(?string $tanggal, bool $denganHari = false): string
{
    if ($tanggal === null || trim($tanggal) === '') {
        return '-';
    }

    $timestamp = strtotime($tanggal);
    if ($timestamp === false) {
        return $tanggal;
    }

    $bulan = [
        1  => 'Januari',
        2  => 'Februari',
        3  => 'Maret',
        4  => 'April',
        5  => 'Mei',
        6  => 'Juni',
        7  => 'Juli',
        8  => 'Agustus',
        9  => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $hari = [
        'Sunday'    => 'Minggu',
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu',
    ];

    $tgl = date('d', $timestamp);
    $bln = $bulan[(int) date('n', $timestamp)];
    $thn = date('Y', $timestamp);

    $hasil = "{$tgl} {$bln} {$thn}";
    if ($denganHari) {
        $namaHari = $hari[date('l', $timestamp)];
        $hasil = "{$namaHari}, {$hasil}";
    }

    return $hasil;
}

/**
 * Memformat waktu (HH:MM:SS) menjadi HH:MM, atau '-' jika kosong.
 */
function formatJam(?string $jam): string
{
    if ($jam === null || trim($jam) === '') {
        return '-';
    }

    return substr($jam, 0, 5);
}
