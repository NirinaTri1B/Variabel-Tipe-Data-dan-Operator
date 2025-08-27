<?php
class PegadaianSyariah {
    // Properties
    // Digunakan untuk menyimpan informasi
    public $pinjaman; 
    public $bunga;
    public $lama_bulan;
    public $hari_telat;

    // Constructor, metode khusus dalam sebuah kelas yang secara otomatis dipanggil saat objek dari kelas tersebut dibuat
    // Memudahkan saat membuat objek baru dengan data yang sudah langsung diisi
    // Function disebut method, yaitu blok kode yang melakukan tugas tertentu, terkait dengan sebuah objek
    function __construct($pinjaman, $bunga, $lama_bulan, $hari_telat) {
        $this->pinjaman = $pinjaman;
        $this->bunga = $bunga;
        $this->lama_bulan = $lama_bulan;
        $this->hari_telat = $hari_telat;
    }

    // Method untuk hitung total pinjaman yang harus dibayar, yaitu pokok pinjaman + bunga (bunga dihitung dalam persen)
    function totalPinjaman() {
        return $this->pinjaman + ($this->pinjaman * $this->bunga / 100);
    }

    // Method untuk hitung angsuran per bulan yang harus dibayar dengan membagi total pinjaman dengan lama cicilan dalam bulan
    function angsuranBulanan() {
        return $this->totalPinjaman() / $this->lama_bulan;
    }

    // Method untuk hitung denda keterlambatan pembayaran berdasarkan persentase denda per hari (0.15%) dikalikan jumlah hari telat
    function denda() {
        return $this->angsuranBulanan() * 0.15/100 * $this->hari_telat;
    }

    // Method untuk hitung total bayar yang harus dilakukan, yaitu angsuran bulan ini ditambah denda keterlambatan
    function totalBayar() {
        return $this->angsuranBulanan() + $this->denda();
    }
}

// Main Program

// Input 
// Bagian ini adalah input data untuk menyimpan nilai pinjaman, bunga, durasi cicilan, dan hari keterlambatan
$pinjaman = 1000000;
$bunga = 10;
$lama_bulan = 5;
$hari_telat = 40;

// Membuat objek baru dari kelas PegadaianSyariah dan mengirimkan data input ke constructor
$toko = new PegadaianSyariah($pinjaman, $bunga, $lama_bulan, $hari_telat);

// Output 
// Bagian ini menampilkan hasil perhitungan ke layar
// Memanggil metode dari objek $toko untuk mendapatkan nilai total pinjaman, angsuran bulanan, denda, dan total bayar.
echo "=== Program Perhitungan Angsuran Hutang ===<br>";
echo "Pinjaman                : Rp " . $pinjaman . "<br>";
echo "Bunga                   : " . $bunga . "%<br>";
echo "Total Pinjaman          : Rp " . $toko->totalPinjaman() . "<br>";
echo "Lama Angsuran (bulan)   : " . $lama_bulan . "<br>";
echo "Besaran Angsuran/Bulan  : Rp " . $toko->angsuranBulanan() . "<br>";
echo "Keterlambatan (hari)    : " . $hari_telat . "<br>";
echo "Denda Keterlambatan     : Rp " . $toko->denda() . "<br>";
echo "Besaran Pembayaran      : Rp " . $toko->totalBayar() . "<br>";
?>