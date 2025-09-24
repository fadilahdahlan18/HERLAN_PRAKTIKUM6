<?php

class Karyawan {
    public $nama;
    public $golongan;
    public $totalJamLembur;
    public $totalGaji;

    private $gajiPokokArray = [
        "Ib" => 1250000, "IIa" => 2400000, "Ic" => 1300000,
        "IIb" => 2500000, "Id" => 1350000, "IIc" => 2600000,
        "IId" => 2700000, "IVa" => 2800000, "IVb" => 2900000,
        "IVc" => 3000000, "IVd" => 3100000
    ];

    public function __destruct() {
        echo "Destructor: Objek Karyawan '$this->nama' dihapus.\n";
    }

    public function __construct($nama, $golongan, $totalJamLembur) {
        $this->setNama($nama);
        $this->setGolongan($golongan);
        $this->setTotalJamLembur($totalJamLembur);
        $this->hitungGaji();
        echo "Constructor: Objek Karyawan '$this->nama' dibuat.\n";
    }

    // Setter
    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function setGolongan($golongan) {
        $this->golongan = $golongan;
        $this->hitungGaji();
    }

    public function setTotalJamLembur($totalJamLembur) {
        $this->totalJamLembur = $totalJamLembur;
        $this->hitungGaji();
    }

    // Getter
    public function getNama() {
        return $this->nama;
    }

    public function getGolongan() {
        return $this->golongan;
    }

    public function getTotalJamLembur() {
        return $this->totalJamLembur;
    }
    
    public function getTotalGaji() {
        return $this->totalGaji;
    }

    // Metode internal untuk perhitungan
    private function hitungGaji() {
        $gajiPokok = $this->gajiPokokArray[$this->golongan] ?? 0;
        $gajiLembur = $this->totalJamLembur * 15000;
        $this->totalGaji = $gajiPokok + $gajiLembur;
    }
}

// Bagian ini yang menerima input dari terminal
echo "Masukkan jumlah karyawan yang ingin diinput: ";
$jumlahKaryawan = (int)trim(fgets(STDIN));

$daftarKaryawan = [];

for ($i = 1; $i <= $jumlahKaryawan; $i++) {
    echo "\n--- Karyawan ke-$i ---\n";
    
    echo "Nama: ";
    $nama = trim(fgets(STDIN));

    echo "Golongan (cth: IIb, IVc): ";
    $golongan = trim(fgets(STDIN));

    echo "Total Jam Lembur: ";
    $jamLembur = (int)trim(fgets(STDIN));
    
    // Membuat objek dan menyimpannya ke array
    $karyawan = new Karyawan($nama, $golongan, $jamLembur);
    $daftarKaryawan[] = $karyawan;
}

echo "\n---------- Laporan Gaji Karyawan YG ----------\n";
echo str_pad("Nama Karyawan", 18) . str_pad("Golongan", 12) . str_pad("Jam Lembur", 15) . str_pad("Total Gaji", 15) . "\n";
echo str_repeat("=", 60) . "\n";

// Menampilkan data yang sudah diinput
foreach ($daftarKaryawan as $karyawan) {
    echo str_pad($karyawan->getNama(), 18);
    echo str_pad($karyawan->getGolongan(), 12);
    echo str_pad($karyawan->getTotalJamLembur(), 15);
    echo str_pad(number_format($karyawan->getTotalGaji(), 0, ',', '.'), 15) . "\n";
}

echo "\n"; // Tambahkan baris kosong untuk kerapian
// Objek akan dihapus otomatis saat program selesai, dan destructor akan berjalan.

?>