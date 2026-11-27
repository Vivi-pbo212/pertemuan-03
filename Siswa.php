<?php

declare(strict_types=1);

class Siswa
{
    private string $nama;
    private int $nilai = 0;

    public function __construct(string $nama, int $nilai = 0)
    {
        $this->setNama($nama);
        $this->setNilai($nilai);
    }

    public function setNama(string $nama): void
    {
        $namaBersih = trim($nama);
        if ($namaBersih === '') {
            throw new InvalidArgumentException('Nama siswa tidak boleh kosong.');
        }

        $this->nama = $namaBersih;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new InvalidArgumentException('Nilai harus berada pada rentang 0 sampai 100.');
        }

        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}
