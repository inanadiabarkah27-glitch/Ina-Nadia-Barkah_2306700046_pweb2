<?php

// 1. Class Induk
class SivitasAkademik {
    protected $nama;

    // Constructor
    public function __construct($nama) {
        $this->nama = $nama;
    }

    // Getter
    public function getNama() {
        return $this->nama;
    }
}

// 2. Class Dosen
class Dosen extends SivitasAkademik {
    private $nidn;

    public function __construct($nama, $nidn) {
        parent::__construct($nama);
        $this->nidn = $nidn;
    }

    public function getDosen() {
        return "Dosen: " . $this->getNama() . " | NIDN: " . $this->nidn;
    }
}

// 3. Class Mahasiswa
class Mahasiswa extends SivitasAkademik {
    private $nim;

    public function __construct($nama, $nim) {
        parent::__construct($nama);
        $this->nim = $nim;
    }

    public function getMahasiswa() {
        return "Mahasiswa: " . $this->getNama() . " | NIM: " . $this->nim;
    }
}

// 4. Instansiasi Object
$dosen1 = new Dosen("Pak ajib", "123456");
$mhs1 = new Mahasiswa("Ina Nadia Barkah", "2306700046");

// 5. Tampilkan
echo $dosen1->getDosen();
echo "<br>";
echo $mhs1->getMahasiswa();

?>
