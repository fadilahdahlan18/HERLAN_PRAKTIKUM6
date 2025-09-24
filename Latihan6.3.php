<?php

class KonversiSuhu {
    private $celcius;
    private $konversi;

    public function __construct($celcius) {
        $this->celcius = $celcius;
        $this->konversi = $this->hitungKonversi();
    }

    private function hitungKonversi() {
        return [
            'reamur' => $this->celcius * 0.8,
            'fahrenheit' => ($this->celcius * 9/5) + 32,
            'kelvin' => $this->celcius + 273.15
        ];
    }

    public function tampilkanHasil() {
        echo "<h1>Konversi Suhu dari Celcius</h1>";
        
        // Input dari get
        if (isset($_GET['suhu'])) {
            $suhu_get = $_GET['suhu'];
            if (is_numeric($suhu_get)) {
                $this->celcius = $suhu_get;
                $this->konversi = $this->hitungKonversi();
            }
        }
        
        // Array dan perulangan
        $satuan = [
            'celcius' => $this->celcius,
            'reamur' => $this->konversi['reamur'],
            'fahrenheit' => $this->konversi['fahrenheit'],
            'kelvin' => $this->konversi['kelvin']
        ];
        
        foreach ($satuan as $key => $value) {
            // Percabangan
            if ($key == 'celcius') {
                echo "<p>suhu dalam $key = " . number_format($value, 2) . " derajat</p>";
            } else {
                echo "<p>suhu dalam $key = " . number_format($value, 2) . " derajat</p>";
            }
        }
    }
}

// Gunakan kelas
// Atur suhu awal atau ambil dari GET
$suhu_awal = isset($_GET['suhu']) ? $_GET['suhu'] : 36;
$konversi = new KonversiSuhu($suhu_awal);
$konversi->tampilkanHasil();

?>