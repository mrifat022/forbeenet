<?php

if (!function_exists('format_rupiah')) {
    function format_rupiah($angka)
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}

if (!function_exists('parse_rupiah')) {
    function parse_rupiah($rupiah)
    {
        return preg_replace('/[^0-9]/', '', $rupiah);
    }
}
