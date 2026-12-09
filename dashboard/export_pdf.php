<?php
include '../config/koneksi.php';

simponi_require_login('../index.php');

require '../vendor/autoload.php';

use Dompdf\Dompdf;

$data = simponi_query($conn,"
SELECT 
    p.*,
    k.nama_kegiatan
FROM perencanaan p
LEFT JOIN kegiatan k
ON p.kegiatan_id = k.id
ORDER BY p.id DESC
");

$html = '

<h2 style="text-align:center;">
Laporan Perencanaan SIMPONI-BPS
</h2>

<table width="100%" border="1" cellspacing="0" cellpadding="8">

<tr>
    <th>No</th>
    <th>Kegiatan</th>
    <th>Bulan</th>
    <th>Volume</th>
    <th>Total</th>
    <th>Status</th>
</tr>

';

$no = 1;

while($d=simponi_fetch_assoc($data)){

$total = $d['volume'] * $d['harga'];

$html .= '

<tr>

<td>'.$no++.'</td>

<td>'.$d['nama_kegiatan'].'</td>

<td>'.$d['bulan'].'</td>

<td>'.$d['volume'].'</td>

<td>
Rp '.number_format($total,0,',','.').'
</td>

<td>'.$d['status'].'</td>

</tr>

';

}

$html .= '</table>';

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','landscape');

$dompdf->render();

$dompdf->stream("laporan-perencanaan.pdf");

?>

