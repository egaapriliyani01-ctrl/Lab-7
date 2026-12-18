<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Anggota;
use App\Models\Buku;
use App\Services\Peminjaman;

$buku = new Buku('Pemrograman Berorientasi Objek PHP');
$anggota = new Anggota('Ega Apriliani');
$layanan = new Peminjaman();

echo $layanan->pinjam($anggota, $buku) . "\n";
echo "CreatedAt Buku: " . ($buku->getCreatedAt() ?? '-') . "\n";
echo "CreatedAt Anggota: " . ($anggota->getCreatedAt() ?? '-') . "\n";
echo $layanan->kembalikan($anggota, $buku) . "\n";
