<?php

class Pegawai
{
    private $nip;
    private $nama;

    public function __construct($nip, $nama)
    {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    public final function getNip()
    {
        return $this->nip;
    }

    public function setNip( $nip)
    {
        $this->nip = $nip;
    }
    public function getNama()
    {
        return $this->nama;
    }

    public function setNama( $nama)
    {
        $this->nama = $nama;
    }

    public function hitungGaji()
    {
        return 0;
    }
}


class PegawaiTetap extends Pegawai
{
    private $gajiPokok;
    private $tunjangan;

    public function __construct(
        $nip,
        $nama,
        $gajiPokok,
        $tunjangan
    ) {
        parent::__construct($nip, $nama);

        $this->gajiPokok = $gajiPokok;
        $this->tunjangan = $tunjangan;
    }

    public function hitungGaji()
    {
        return $this->gajiPokok + $this->tunjangan;
    }
}



class PegawaiKontrak extends Pegawai
{
    private $gajiBulanan;

    public function __construct(
         $nip,
         $nama,
         $gajiBulanan
    ) {
        parent::__construct($nip, $nama);

        $this->gajiBulanan = $gajiBulanan;
    }

    // Overriding hitungGaji()
    public function hitungGaji()
    {
        return $this->gajiBulanan;
    }
}



final class LaporanPegawai
{
    public function tampilkan(array $pegawai): void
    {
        echo "<h2>Laporan Data Pegawai</h2>";

        echo "<table border='1' cellpadding='10' cellspacing='0'>";
        echo "<tr>";
        echo "<th>NIP</th>";
        echo "<th>Nama</th>";
        echo "<th>Jenis Pegawai</th>";
        echo "<th>Gaji</th>";
        echo "</tr>";

        foreach ($pegawai as $data) {

            if ($data instanceof PegawaiTetap) {
                $jenis = "Pegawai Tetap";
            } elseif ($data instanceof PegawaiKontrak) {
                $jenis = "Pegawai Kontrak";
            } else {
                $jenis = "Pegawai";
            }

            echo "<tr>";
            echo "<td>" . $data->getNip() . "</td>";
            echo "<td>" . $data->getNama() . "</td>";
            echo "<td>" . $jenis . "</td>";
            echo "<td>Rp " . number_format(
                $data->hitungGaji(),
                0,
                ',',
                '.'
            ) . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
}


$daftarPegawai = [
    new PegawaiTetap(
        "P001",
        "Andi",
        5000000,
        1000000
    ),

    new PegawaiKontrak(
        "P002",
        "Siti",
        4000000
    ),

    new PegawaiTetap(
        "P003",
        "Budi",
        5000000,
        1000000
    ),

];



$laporan = new LaporanPegawai();
$laporan->tampilkan($daftarPegawai);

?>
