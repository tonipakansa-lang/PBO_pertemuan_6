<?php
// LAB 6 — Abstraction & polymorphism

// 1. ABSTRACT CLASS BANGUN DATAR
abstract class BangunDatar
{
    abstract public function luas(): float;

    abstract public function keliling(): float;
}

// 2. CLASS LINGKARAN
class Lingkaran extends BangunDatar
{
    public function __construct(private float $r) {}

    public function luas(): float
    {
        return M_PI * ($this->r ** 2);
    }

    public function keliling(): float
    {
        return 2 * M_PI * $this->r;
    }
}

// 3. CLASS PERSEGI
class Persegi extends BangunDatar
{
    public function __construct(private float $sisi) {}

    public function luas(): float
    {
        return $this->sisi ** 2;
    }

    public function keliling(): float
    {
        return 4 * $this->sisi;
    }
}

// 4. CLASS PERSEGI PANJANG
class PersegiPanjang extends BangunDatar
{
    public function __construct(
        private float $p,
        private float $l
    ) {}

    public function luas(): float
    {
        return $this->p * $this->l;
    }

    public function keliling(): float
    {
        return 2 * ($this->p + $this->l);
    }
}

// 5. INTERFACE NOTIFIKASI
interface Notifikasi
{
    public function kirim(string $pesan): string;
}

// 6. CLASS EMAIL
class Email implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "Email terkirim: " . $pesan;
    }
}

// 7. CLASS WHATSAPP
class WhatsApp implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "WhatsApp terkirim: " . $pesan;
    }
}

// 8. CLASS SMS
class SMS implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "SMS terkirim: " . $pesan;
    }
}

// 9. FUNGSI KIRIM SEMUA (POLYMORPHISM)
function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];

    foreach ($notifikasi as $n) {
        $hasil[] = $n->kirim($pesan);
    }

    return $hasil;
}

// 10. CONTOH PENGGUNAAN

$daftarBangun = [
    new Lingkaran(7),
    new Persegi(4),
    new PersegiPanjang(8, 4)
];

foreach ($daftarBangun as $bangun) {
    echo "Luas: " . $bangun->luas() . PHP_EOL;
    echo "Keliling: " . $bangun->keliling() . PHP_EOL;
}

$daftarNotifikasi = [
    new Email(),
    new WhatsApp(),
    new SMS()
];

$hasil = kirimSemua(
    $daftarNotifikasi,
    "Pengumuman perkuliahan dimulai pukul 08.00"
);

foreach ($hasil as $pesan) {
    echo $pesan . PHP_EOL;
}
