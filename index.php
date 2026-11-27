<?php

declare(strict_types=1);

require_once __DIR__ . '/Rekening.php';
require_once __DIR__ . '/Siswa.php';

/*
 * Contoh akses ilegal yang ditolak PHP (karena properti bersifat private):
 *
 * $rekTest = new Rekening('001', 'Andi');
 * echo $rekTest->saldo;          // Error: Cannot access private property Rekening::$saldo
 * $rekTest->saldo = 999999;      // Error: Cannot access private property Rekening::$saldo
 *
 * $siswaTest = new Siswa('Budi', 85);
 * echo $siswaTest->nilai;        // Error: Cannot access private property Siswa::$nilai
 */

echo "=== Uji Class Rekening ===\n";
$rekening1 = new Rekening('001', 'Novy Astoty');
$rekening2 = new Rekening('002', 'Rina Kartika');

$rekening1->setor(100000);
var_dump($rekening1->setor(-5));     // bool(false) - ditolak
var_dump($rekening1->tarik(250000)); // bool(false) - melebihi saldo
$rekening1->tarik(20000);
$rekening1->transfer($rekening2, 30000);

echo $rekening1->getInfo() . "\n";
echo $rekening2->getInfo() . "\n";

echo "\nRiwayat Rekening 1:\n";
foreach ($rekening1->getRiwayat() as $item) {
    echo "- {$item}\n";
}

echo "\n=== Uji Class Siswa ===\n";
$siswa = new Siswa('Novy Astoty', 90);
echo "Nama: {$siswa->getNama()} | Nilai: {$siswa->getNilai()}\n";

$siswa->setNilai(95);
echo "Setelah update nilai valid: {$siswa->getNilai()}\n";

try {
    $siswa->setNilai(150); // Ditolak karena di luar 0-100
} catch (InvalidArgumentException $e) {
    echo "Validasi nilai 150 ditolak: {$e->getMessage()}\n";
}
