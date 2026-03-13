<?php
//parents
class BangunDatar {
    public function hitungLuas(){
        echo "Menghitung luas bangun datar";
    }
}
//child
class Persegi extends BangunDatar {
    public function hitungLuas(){
        $sisi = 5;
        $luas = $sisi * $sisi;
        echo "Luas Persegi: " . $luas;
    }
}
//child
class Lingkaran extends BangunDatar {
    public function hitungLuas(){
        $r = 10;
        $luas = pi() * $r * $r;
        echo "Luas Lingkaran: " . round($luas, 2);
    }
}
//child
class Segitiga extends BangunDatar {
    public function hitungLuas(){
        $alas = 9;
        $tinggi = 4;
        $luas = 0.5 * $alas * $tinggi;
        echo "Luas Segitiga: " . $luas;
    }
}
//object
$persegi = new Persegi();
$lingkaran = new Lingkaran();
$segitiga = new Segitiga();

$persegi->hitungLuas();
echo "<br>";

$lingkaran->hitungLuas();
echo "<br>";

$segitiga->hitungLuas();
?>