<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ojek Online</title>
        <link rel="stylesheet" href="style.css">
</head>
<body>
    <center>
        <h1>Sistem Ojek Online</h1>
    </center>
 
    <br><br>
 
    <form action="" method="POST">
        <label>Nama</label> <br>
        <input type="text" name="nama" required><br>
 
        <label>NoHp</label> <br>
        <input type="text" name="noHp" required><br>
 
        <label>Jarak Tempuh (km)</label> <br>
        <input type="number" name="jarak" required><br>
 
        <label>Jenis Layanan</label> <br>
        <select name="layanan">
            <option value="goRideReguler">GoRide Reguler</option>
                <option value="goRidePrioritas">GoRide Prioritas</option>
                    <option value="goCar">GoCar</option>
                <option value="goCarXL">GoCar XL</option>
            <option value="goFood">GoFood</option>
        </select><br>
 
        <label>Metode Pembayaran</label> <br>
        <select name="transaksi">
            <option value="ewl">E-wallet</option>
                <option value="tfb">Transfer Bank</option>
                    <option value="csh">Cash</option>
        </select><br>
 
        <label>Voucher</label> <br><br>
        
        <input type="text" name="vc"><br><br>
 
        <button type="submit" name="hitung">Bayar</button> <br><br>
    </form>
 
</body>
 
<?php
    class User {
        public $nama;
        public $noHp;
 
        public function setNama($nama) {
             if($nama != "") {
                    $this->nama = $nama;
             } else {
                echo "Nama tidak boleh kosong";
             }
        }
 
        public function setNoHp($noHp) {
            $this->noHp = $noHp;
        }
 
        public function getNama() {
            return $this->nama;
        }
 
        public function getStatus() {
            return "Member";
        }
    }
 
    class Pelanggan extends User {
        public $poin;
 
        public function getStatus() {
            return "Member";
        }
 
        public function tambahPoin($total) {
            $this->poin = floor($total / 10000);
            return $this->poin;
        }
    }
 
    class Layanan {
        public $goRideReguler = 2000;
        public $goRidePrioritas  = 3000;
        public $goCar = 4500;
        public $goCarXL = 6000;
        public $goFood = 2000;
 
        public function setTarif($grr, $grp, $gc, $gcx, $gf) {
             $this->goRideReguler = $grr;
                $this->goRidePrioritas = $grp;
                    $this->goCar = $gc;
                        $this->goCarXL = $gcx;
                            $this->goFood = $gf;
        }
 
        public function getTarif($jenis) {
                                if($jenis == "goRideReguler") return $this->goRideReguler;
                            if($jenis == "goRidePrioritas") return $this->goRidePrioritas;
                        if($jenis == "goCar") return $this->goCar;
                    if($jenis == "goCarXL") return $this->goCarXL;
                if($jenis == "goFood") return $this->goFood;
            return 0;
        }
 
        public function getJenisLayanan($jenis) {
            return $jenis;
        }
    }
 
    class Voucher {
        public $kodeVoucher;
        public $diskonPersen;
 
        public static $hemat10 = 0.10;
        public static $hemat20 = 0.20;
        public static $hemat30 = 0.30;
 
        
        public static function getDiskonVoucher($kode) {
            if ($kode == "vc10") {
                return self::$hemat10; 
            } elseif ($kode == "vc20") {
                return self::$hemat20; 
            } elseif ($kode == "vc30") {
                return self::$hemat30; 
            } else {
                return 0; 
            }
        }
 
        public static function getLabelVoucher($kode) {
            if ($kode == "vc10") return "vc10";
                if ($kode == "vc20") return "vc20";
                    if ($kode == "vc30") return "vc30";
            return "Tidak Ada";
        }
    }
 
    class Pembayaran {
        public function getMetode() {
            return "Metode Pembayaran";
        }
    }
 
    class EWallet extends Pembayaran {
        public function getBiayaAdmin() {
            return 1000;
        }
 
        public function getNamaMetode() {
            return "E-Wallet";
        }
    }
 
    class TransferBank extends Pembayaran {
        public function getBiayaAdmin() {
            return 2500;
        }
 
        public function getNamaMetode() {
            return "Transfer Bank";
        }
    }
 
    class Cash extends Pembayaran {
        public function getBiayaAdmin() {
            return 0;
        }
 
        public function getNamaMetode() {
            return "Cash";
        }
    }
 
    class Transaksi {
        public $pelanggan;
        public $layanan;
        public $pembayaran;
        public $voucher;
        public $jarakTempuh;
        public $tarifPerKm;
 
        private static $totalTransaksi = 0;
 
        public function __construct($pelanggan, $l, $p, $v, $j, $tp) {
            $this->pelanggan = $pelanggan; 
            $this->layanan = $l; 
            $this->pembayaran = $p; 
            $this->voucher = $v; 
            $this->jarakTempuh = $j;
            $this->tarifPerKm = $tp;
            self::$totalTransaksi++;
        }
 
        public static function getTotalTransaksi() {
            return self::$totalTransaksi;
        }
 
            public function jarak() {
                return ($this->jarakTempuh <= 0) ? "Jarak harus lebih dari 0" : $this->jarakTempuh;
            }
 
        public function hitungSubtotal() {
            return $this->jarakTempuh * $this->tarifPerKm;
        }
 
            public function hitungDiskonMember($subtotal) {
                return ($subtotal > 50000) ? $subtotal * 0.05 : 0;
            }
 
        public function hitungDiskonVoucher($subtotal) {
            $persenDiskon = Voucher::getDiskonVoucher($this->voucher);
            return $subtotal * $persenDiskon;
        }
 
            public function hitungBiayaAdmin() {
                return $this->pembayaran->getBiayaAdmin();
            }
 
        public function hitungTotal($subtotal, $diskonMember, $diskonVoucher, $biayaAdmin) {
            return $subtotal - $diskonMember - $diskonVoucher + $biayaAdmin;
        }
    }
 
$errors = [];

    if(isset($_POST['hitung'])) {
        $nama_input    = $_POST['nama'];
        $noHp_input    = $_POST['noHp'];
        $jarak_input   = $_POST['jarak'];
        $layanan_input = $_POST['layanan'];
        $transaksi_input = $_POST['transaksi'];
        $voucher_input = $_POST['vc'];


       if (!is_numeric($noHp_input) || strlen($noHp_input) < 10) {
            $errors['noHp'] = "NoHp harus berupa angka dan panjang minimal 10 digit.";
        }

        if ($jarak_input <= 0) {
            $errors['jarak'] = "Jarak harus lebih dari 0";
        }

        
        if (!empty($errors)) {
        echo '<div class="container error-box">';
        echo '<h3>Terjadi Kesalahan:</h3><ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul></div>';
    } else {
        try {
        
        $li = new Pelanggan();
        $li->setNama($nama_input);
        $li->setNoHp($noHp_input);
 
        $lu   = new Layanan();
        $tarif = $lu->getTarif($layanan_input);
 
        if ($transaksi_input == "ewl") {
            $metodePembayaran = new EWallet();
        } elseif ($transaksi_input == "tfb") {
            $metodePembayaran = new TransferBank();
        } else {
            $metodePembayaran = new Cash();
        }
 
        $te = new Transaksi($li, $layanan_input, $metodePembayaran, $voucher_input, $jarak_input, $tarif);
 
        $subtotal      = $te->hitungSubtotal();
        $diskonMember  = $te->hitungDiskonMember($subtotal);
        $diskonVoucher = $te->hitungDiskonVoucher($subtotal);
        $biayaAdmin    = $te->hitungBiayaAdmin();
        $total         = $te->hitungTotal($subtotal, $diskonMember, $diskonVoucher, $biayaAdmin);
        $poin          = $li->tambahPoin($total);
    

    
?>
    <div class="card">

    <h2>STRUK PEMBAYARAN</h2>

     <div class="section-title">Data Pelanggan</div>
 
     <div class="info">
     <label>Nama Pengguna : <?php echo $li->getNama(); ?></label><br>
    </div>
    
     <div class="info">
        <label>Nomor Hp : <?php echo $li->noHp; ?></label><br>
    </div>

        <div class="info">
            <label>Status : <?php echo $li->getStatus(); ?></label><br>
        </div>

            <div class="info">
                <label>Poin Reward : <?php echo $poin; ?> Poin</label><br><br>
            </div>

    <div class="info">
    <label>Layanan : <?php echo $lu->getJenisLayanan($layanan_input); ?></label><br>
     </div>

    <div class="info"> 
    <label>Jarak : <?php echo $te->jarak(); ?> km</label><br>
    </div>

    <div class="info">
            <label>Tarif/Km : Rp <?php echo $tarif; ?></label><br><br>
    </div>
    <div class="info">
    <label>Subtotal : Rp <?php echo $subtotal; ?></label><br>
    </div>

    <div class="info">
        <label>Diskon Member (5%) : Rp <?php echo $diskonMember; ?></label><br>
        </div>

        <div class="info">
        <label>Voucher (<?php echo Voucher::getLabelVoucher($voucher_input); ?>) : Rp <?php echo $diskonVoucher; ?></label><br>
        </div>

        <div class="info">
        <label>Biaya Admin (<?php echo $metodePembayaran->getNamaMetode(); ?>) : Rp <?php echo $biayaAdmin; ?></label><br>
        </div>
        
         <div class="total">
        <b><label>Total Bayar : Rp <?php echo $total; ?></label></b>
  </div>
</div>
<?php 
    } catch (Exception $e) {
            echo '<div class="container error-box"><h3>Error:</h3>' . htmlspecialchars($e->getMessage()) . '</div>';
        }
    }
} 
 
    //Aturan perhitungan :
// Subtotal : Jarak * Tarif
// Diskon member : Jika subtotal > 50.000
// Diskon member =  5% atau 0.05

// Diskon Voucher :
//  Metode :       |      Admin :
//  E-Wallet       |     Rp.1.000
//  Transfer Bank  |     Rp.2.500
//  Cash           |     Rp.0


//  Total = Subtotal - Diskon member - Diskon voucher + Biaya Admin

//  Validasi :
//  Nama tidak boleh kosong, Jarak harus lebih dari 0
//  Voucher harus sesuai daftar voucher, Nomor HP minimal 10 digit
    

    //  Static property :
    // simpan jumlah transaksi: private static $totalTransaksi;
    // method : getTotalTransaksi()
?>
 
</html>