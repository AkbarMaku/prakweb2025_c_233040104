<?php 

// Class/Blueprint
class Rumah{

    public $warnaCat = "Putih";
    public $jumlahKamar = "4";
    public $alamat = "Jln. akbar";

// Method/fungsi
    public function __construct($warnaCat, $jumlahKamar){
        $this->warnaCat = $warnaCat;
        $this->jumlahKamar = $jumlahKamar;
    }

    public function kunciPintu() {
        return "rumah ini dikunci";
    }

    public function gantiWarna($warnaBaru) {
        $this->warnaCat = $warnaBaru;
        return "Warna rumah ini berhasil diubah menjadi " . $this->warnaCat;
    }
    
}

function pasangListrik(Rumah $rumah){
    return "Rumah ini dipasang listrik, rumah yang berwarna " . $rumah->warnaCat;
}

$rumahAndi = new Rumah('biru', 7);
echo pasangListrik($rumahAndi);
echo "<br>";

//Object
    // Rumah Saya
    $rumahSaya = new Rumah('ijo', 5);
    // $rumahSaya->gantiWarna('merah');
    echo "Rumah saya: " . $rumahSaya->warnaCat;
    echo "<br>";
    echo "Rumah saya terdapat $rumahSaya->jumlahKamar kamar";
    echo "<br>";
    // Rumah Tetangga
     $rumahTetangga = new Rumah('item', 3);
    // $rumahTetangga->gantiWarna('kuning');
    echo "Rumah tetangga: " . $rumahTetangga->warnaCat;
    echo "<br>";
    echo "Rumah tetangga terdapat $rumahTetangga->jumlahKamar kamar";
    echo "<br>";

?>