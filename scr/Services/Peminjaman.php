<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Anggota;
use App\Models\Buku;
use RuntimeException;

class Peminjaman
{
    public function pinjam(Anggota $anggota, Buku $buku): string
    {
        if (!$buku->isTersedia()) {
            throw new RuntimeException("Buku '{$buku->getJudul()}' sedang dipinjam.");
        }

        $buku->setTersedia(false);

        return sprintf(
            "%s meminjam buku '%s' (dicatat: %s)",
            $anggota->getNama(),
            $buku->getJudul(),
            $buku->getCreatedAt() ?? '-'
        );
    }

    public function kembalikan(Anggota $anggota, Buku $buku): string
    {
        $buku->setTersedia(true);

        return sprintf(
            "%s mengembalikan buku '%s'",
            $anggota->getNama(),
            $buku->getJudul()
        );
    }
}
