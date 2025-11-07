<?php 

class produk {

    //properti
    public $judul, $penerbit, $harga;

    public function __construct($judul, $penerbit, $harga)
    {
        $this->$judul = $judul;
        $this->$penerbit = $penerbit;
        $this->$harga = $harga;
    }

    public function getLabel(){
        return $this->judul . "||" . $this->penerbit;
    }

}

class komik extends produk {
    public $jumlahHalaman;

    public function __construct($judul, $penerbit, $harga, $jumlahHalaman)
    {
        $this->jumlahHalaman = $jumlahHalaman;
        parent:: __construct($judul, $penerbit, $harga);
    }

    public function getinfokomik(){
        echo "Label: " . parent::getLabel();
        echo "<br>";
        echo "Harga: " . $this->harga;
        echo "<br>";
        echo "Jumlah halaman: " . $this->jumlahHalaman;
        echo "<br>";
    }

    public function getLabel()
    {
        return $this->judul;
    }
}

$komik1 = new komik('sinchan', 'gramedia', 10000, 100);
// $komik1->getinfokomik();
echo $komik1->judul;

?>