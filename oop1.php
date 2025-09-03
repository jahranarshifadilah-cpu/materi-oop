<?php
class kucing {
    public $warna = "hitam";
    public $jumlah_kaki = "4";

    public function bersuara()
    {
        return "meong meong";
    }

    public function berburu()
    {
        return "berburu tikus";
    }
}

$kucing1 = new kucing();
echo "warna kucing : " . $kucing1->warna . "<br>";
echo "jumlah kaki kucing : " . $kucing1->jumlah_kaki . "<br>";
echo "suara kucing : " . $kucing1->bersuara() . "<br>";

echo "<hr>";

class motor
{
    public $merk_motor  = "honda";
    public $warna_motor = "hitam";

    public function jalan()
    {
        return " sedang di kendarai";
    }

    public function berhenti()
    {
        return "motor berhenti";
    }
}
$motor1 = new motor();
echo "merk motor : " . $motor1->merk_motor . "<br>";
echo "warna motor : " . $motor1->warna_motor . "<br>";
echo "motor ini : " . $motor1->jalan() . "<br>";

?>