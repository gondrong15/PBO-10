<?php
class Mahasiswa {
    private $nama = "Andi";
    private $nilai = 85;

    public function getNama() {
        return $this->nama;
    }

    public function getNilai() {
        return $this->nilai;
    }
}

$objek = new Mahasiswa();
echo "Nama : " . $objek->getNama();
echo "<br>";
echo "Nilai : " . $objek->getNilai();

// Eksperimen error: echo $objek->nilai;
// Property private tidak dapat diakses langsung dari luar class.
