<?php
include 'koneksi.php';

// Ambil data transaksi
$data = mysqli_query($koneksi, "SELECT * FROM tbl_transaksi");

// Header untuk export Word
header("Content-Type: application/vnd.ms-word");
header("Content-Disposition: attachment;filename=Laporan_Transaksi.doc");
header("Cache-Control: max-age=0");

// Membuat header dokumen Word
echo "<html>";
echo "<body>";
echo "<h1>Laporan Transaksi</h1>";
echo "<table border='1' cellspacing='0' cellpadding='5'>";
echo "<tr>
        <th>No</th>
        <th>Nik</th>
        <th>Nopol</th>
        <th>Tanggal Booking</th>
        <th>Tanggal Ambil</th>
        <th>Tanggal Kembali</th>
        <th>Supir</th>
        <th>Total</th>
        <th>Downpayment</th>
        <th>Kekurangan</th>
        <th>Status</th>
    </tr>";

// Mengisi data
$no = 1;
while ($d = mysqli_fetch_array($data)) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . $d['nik'] . "</td>";
    echo "<td>" . $d['nopol'] . "</td>";
    echo "<td>" . $d['tgl_booking'] . "</td>";
    echo "<td>" . $d['tgl_ambil'] . "</td>";
    echo "<td>" . $d['tgl_kembali'] . "</td>";
    echo "<td>" . ($d['supir'] == '1' ? 'Ya' : 'Tidak') . "</td>";
    echo "<td>" . $d['total'] . "</td>";
    echo "<td>" . $d['downpayment'] . "</td>";
    echo "<td>" . $d['kekurangan'] . "</td>";
    echo "<td>" . $d['status'] . "</td>";
    echo "</tr>";
}

echo "</table>";
echo "</body>";
echo "</html>";
exit();
?>