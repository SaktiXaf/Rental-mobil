<?php
include 'koneksi.php';

// Ambil data transaksi
$data = mysqli_query($koneksi, "SELECT * FROM tbl_transaksi inner join tbl_member on tbl_member.nik = tbl_transaksi.nik");

// Header untuk export Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment;filename=Laporan_Transaksi.xls");
header("Cache-Control: max-age=0");

// Membuat header kolom
echo "No\tNik\tNopol\tnama\tTanggal Booking\tTanggal Ambil\tTanggal Kembali\tSupir\tTotal\tDownpayment\tKekurangan\tStatus\n";

// Mengisi data
$no = 1;
while ($d = mysqli_fetch_array($data)) {
    echo $no++ . "\t";
    echo $d['nik'] . "\t";
    echo $d['nopol'] . "\t";
    echo $d['nama'] . "\t";
    echo $d['tgl_booking'] . "\t";
    echo $d['tgl_ambil'] . "\t";
    echo $d['tgl_kembali'] . "\t";
    echo ($d['supir'] == '1' ? 'Ya' : 'Tidak') . "\t";
    echo $d['total'] . "\t";
    echo $d['downpayment'] . "\t";
    echo $d['kekurangan'] . "\t";
    echo $d['status'] . "\n";
}
exit();
?>