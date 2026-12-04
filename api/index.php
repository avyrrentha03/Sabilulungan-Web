<?php require 'inc.php';need(['pengelola','pembeli','pengrajin']);$r=$_SESSION['u']['role'];
if($r=='pembeli')go('katalog.php');if($r=='pengrajin')go('produksi.php');
$c=array_column(q("SELECT status_pesanan s,COUNT(*) c FROM pesanan GROUP BY 1"),'c','s');
$o=q("SELECT p.*,u.nama FROM pesanan p JOIN pengguna u ON u.id_pengguna=p.id_pembeli ORDER BY p.id_pesanan DESC LIMIT 7");
top('Dashboard Pengelola');$bg=['#d3f9e8','#ffe8cc','#ffc9de','#fde1e6'];$k=['Menunggu Konfirmasi','Desain','Produksi','Selesai'];?>
<div class="card2"><h6>Ringkasan Pesanan</h6><div class="row g-3"><?php foreach($k as $i=>$s)echo "<div class='col-6 col-md-3'><div class=sc style='background:{$bg[$i]}'><b>".($c[$s]??0)."</b>".h($s)."</div></div>"?></div></div>
<div class="card2"><h6>Pesanan Terbaru</h6><div class=table-responsive><table class="table align-middle"><tr><th>No</th><th>Pembeli</th><th>Tanggal</th><th>Jenis</th><th>Total</th><th>Remark</th></tr>
<?php foreach($o as $x)echo "<tr><td>".no($x['id_pesanan'])."</td><td>".h($x['nama'])."</td><td>".h($x['tgl_pesanan'])."</td><td>".h($x['jenis_pesanan'])."</td><td>".rp($x['total_harga'])."</td><td>".bd($x['status_pesanan'])."</td></tr>"?></table></div><a href=pesanan.php>Lihat semua →</a></div>
<?php bot();
