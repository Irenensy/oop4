<?php
class Segitiga {
    // properti
    private $alas;
    private $tinggi;
    private $sisiA;
    private $sisiB;
    private $sisiC;

    // constructor
    public function __construct($alas, $tinggi, $sisiA, $sisiB, $sisiC) {
        $this->alas = $alas;
        $this->tinggi = $tinggi;
        $this->sisiA = $sisiA;
        $this->sisiB = $sisiB;
        $this->sisiC = $sisiC;
    }

    // hitung luas 
    public function hitungLuas() {
        return 0.5 * $this->alas * $this->tinggi;
    }

    // hitung keliling 
    public function hitungKeliling() {
        return $this->sisiA + $this->sisiB + $this->sisiC;
    }

    // cek jenis segitiga
    public function cekJenis() {
        if ($this->sisiA == $this->sisiB && $this->sisiB == $this->sisiC) {
            return "Sama Sisi";
        } elseif ($this->sisiA == $this->sisiB || $this->sisiB == $this->sisiC || $this->sisiA == $this->sisiC) {
            return "Sama Kaki";
        } else {
            return "Sembarang";
        }
    }

    
    public function getInfo() {
        echo "===== INFORMASI SEGITIGA ======\n";
        echo "Alas : " . $this->alas . "\n";
        echo "Tinggi : " . $this->tinggi . "\n";
        echo "Sisi : " . $this->sisiA . ", " . $this->sisiB . ", " . $this->sisiC . "\n";
        echo "Luas : " . $this->hitungLuas() . "\n";
        echo "Keliling : " . $this->hitungKeliling() . "\n";
        echo "Jenis : " . $this->cekJenis() . "\n";
        echo "===============================\n\n";
    }
}
?>
