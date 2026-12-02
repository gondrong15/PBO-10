<?php
final class Kendaraan {
    public function berjalan() {
        echo "Kendaraan sedang berjalan";
    }
}

$objek = new Kendaraan();
$objek->berjalan();

// Eksperimen error (hapus komentar untuk mencoba):
// class Mobil extends Kendaraan {}
// Error: Class Mobil cannot extend final class Kendaraan.
