<?php

class PengelolaanNilai
{
    private $nim;
    private $nama;
    private $matkul;
    private $tugas;
    private $uts;
    private $uas;

    public function __construct($nim, $nama, $matkul, $tugas, $uts, $uas)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->matkul = $matkul;
        $this->tugas = $tugas;
        $this->uts = $uts;
        $this->uas = $uas;
    }

    public function getNim()
    {
        return $this->nim;
    }

    public function setNim($nim)
    {
        $this->nim = $nim;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function setNama($nama)
    {
        $this->nama = $nama;
    }

    public function getMatkul()
    {
        return $this->matkul;
    }

    public function setMatkul($matkul)
    {
        $this->matkul = $matkul;
    }

    public function getTugas()
    {
        return $this->tugas;
    }

    public function setTugas($tugas)
    {
        $this->tugas = $tugas;
    }

    public function getUts()
    {
        return $this->uts;
    }

    public function setUts($uts)
    {
        $this->uts = $uts;
    }

    public function getUas()
    {
        return $this->uas;
    }

    public function setUas($uas)
    {
        $this->uas = $uas;
    }

    public function cekInput()
    {
        $error = [];

        if ($this->nim == "" || $this->nama == "" || $this->matkul == "") {
            $error[] = "NIM, nama, dan mata kuliah harus diisi.";
        }

        $semuaNilai = [$this->tugas, $this->uts, $this->uas];

        foreach ($semuaNilai as $nilai) {
            if (!is_numeric($nilai)) {
                $error[] = "Nilai harus berupa angka.";
                break;
            } else if ($nilai < 0 || $nilai > 100) {
                $error[] = "Nilai harus antara 0 sampai 100.";
                break;
            }
        }

        return $error;
    }

    public function hitungNilaiAkhir()
    {
        $hasil = ($this->tugas * 0.3) + ($this->uts * 0.3) + ($this->uas * 0.4);
        return $hasil;
    }

    public function tentukanGrade()
    {
        $nilai = (int) ($this->hitungNilaiAkhir() / 10);

        switch ($nilai) {
            case 10:
            case 9:
                $grade = "A";
                break;
            case 8:
                $grade = "B";
                break;
            case 7:
                $grade = "C";
                break;
            case 6:
                $grade = "D";
                break;
            default:
                $grade = "E";
                break;
        }

        return $grade;
    }

    public function tentukanStatus()
    {
        if ($this->hitungNilaiAkhir() >= 70) {
            return "Lulus";
        } else {
            return "Remidi";
        }
    }
}