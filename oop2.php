<?php
 class kucing {
    public $nama;
    public $warna;
    public $jenis;

    public function __construct($nama,$warna,$jenis)
    {
        $this->nama = $nama;
        $this->warna = $warna;
        $this->jenis = $jenis;
    }

    public function makam()
    {
        return "kucing sedang makan";
    }
 }
 $kucing1 = new kucing("lucy","hitam","persia");
 echo "nama kucing : " . $kucing1->nama . "<br>";
 echo "warna kucing : " . $kucing1->warna . "<br>";
 echo "jenis kucing : " . $kucing1->jenis . "<br>";
?>