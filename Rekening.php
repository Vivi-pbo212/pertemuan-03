<?php

declare(strict_types=1);

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0.0;

    /** @var array<int, string> */
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik, float $saldoAwal = 0.0)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;

        if ($saldoAwal > 0) {
            $this->saldo = $saldoAwal;
            $this->riwayat[] = "Saldo awal: " . number_format($saldoAwal, 2, '.', '');
        }
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            $this->riwayat[] = "Gagal setor: jumlah tidak valid ({$jumlah})";
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayat[] = "Setor: +" . number_format($jumlah, 2, '.', '');
        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            $this->riwayat[] = "Gagal tarik: jumlah tidak valid ({$jumlah})";
            return false;
        }

        if ($jumlah > $this->saldo) {
            $this->riwayat[] = "Gagal tarik: saldo tidak mencukupi ({$jumlah})";
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = "Tarik: -" . number_format($jumlah, 2, '.', '');
        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            $this->riwayat[] = "Gagal transfer ke {$tujuan->nomor}: jumlah {$jumlah}";
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = "Transfer keluar ke {$tujuan->nomor}: -" . number_format($jumlah, 2, '.', '');

        $tujuan->saldo += $jumlah;
        $tujuan->riwayat[] = "Transfer masuk dari {$this->nomor}: +" . number_format($jumlah, 2, '.', '');

        return true;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    /** @return array<int, string> */
    public function getRiwayat(): array
    {
        return $this->riwayat;
    }

    public function getInfo(): string
    {
        return "Rekening {$this->nomor} ({$this->pemilik}) | Saldo: " . $this->getSaldo();
    }
}
