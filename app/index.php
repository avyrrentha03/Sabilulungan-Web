<?php require 'inc.php';need(['pengelola','pembeli','pengrajin']);$r=$_SESSION['u']['role'];
if($r=='pembeli')go('katalog.php');if($r=='pengrajin')go('produksi.php');
$c=array_column(q("SELECT status_pesanan s,COUNT(*) c FROM pesanan GROUP BY 1"),'c','s');
$o=q("SELECT p.*,u.nama FROM pesanan p JOIN pengguna u ON u.id_pengguna=p.id_pembeli ORDER BY p.id_pesanan DESC LIMIT 7");
top('Dashboard Pengelola');$bg=['#d3f9e8','#ffe8cc','#ffc9de','#fde1e6'];$k=['Menunggu Konfirmasi','Desain','Produksi','Selesai'];?>
<div class="card2"><h6>Ringkasan Pesanan</h6><div class="row g-3"><?php foreach($k as $i=>$s)echo "<div class='col-6 col-md-3'><div class=sc style='background:{$bg[$i]}'><b>".($c[$s]??0)."</b>".h($s)."</div></div>"?></div></div>
<div class="card2"><h6>Pesanan Terbaru</h6><div class=table-responsive><table class="table align-middle"><tr><th>No</th><th>Pembeli</th><th>Tanggal</th><th>Jenis</th><th>Total</th><th>Remark</th></tr>
<?php foreach($o as $x)echo "<tr><td>".no($x['id_pesanan'])."</td><td>".h($x['nama'])."</td><td>".h($x['tgl_pesanan'])."</td><td>".h($x['jenis_pesanan'])."</td><td>".rp($x['total_harga'])."</td><td>".bd($x['status_pesanan'])."</td></tr>"?></table></div><a href=pesanan.php>Lihat semua →</a></div>
<?php bot();

<?php require 'inc.php';
if(!empty($_SESSION['u']))go(['pengelola'=>'dashboard.php','desain'=>'desain.php','pengrajin'=>'produksi.php','pembeli'=>'katalog.php'][$_SESSION['u']['role']]);
?><!doctype html><html lang=id><head><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>Sabilulungan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel=stylesheet>
<style>body{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:16px;background:linear-gradient(160deg,#d3f9d8,#ffdeeb,#ffe8cc)}.bx{background:#fff;border-radius:20px;padding:32px;width:100%;max-width:620px;box-shadow:0 8px 30px #0002}.pk{display:block;padding:14px 16px;border-radius:14px;text-decoration:none;color:#222;font-weight:600;box-shadow:0 3px 6px #0002;height:100%}.pk:hover{filter:brightness(.96);color:#000}.pk small{display:block;font-weight:400;color:#555}</style></head><body><div class=bx>
<h4 class="fw-bold text-center" style="color:#0ca678">🧵 Rumah Tenun Sutra Sabilulungan</h4><p class="text-center text-muted">Sistem Pencatatan dan Pemantauan Pesanan Produksi</p>
<?=fl()?><h6 class=mt-3>Untuk Pembeli</h6><div class="row g-2 mb-3">
<div class="col-6"><a class=pk style="background:#d3f9e8" href="login.php?peran=pembeli">Login Pembeli<small>Sudah punya akun</small></a></div>
<div class="col-6"><a class=pk style="background:#ffe8cc" href="daftar.php">Buat Akun Baru<small>Gratis dan cepat</small></a></div>
</div>
<h6>Untuk Staf</h6><div class="row g-2"><div class="col-12 col-md-4"><a class=pk style="background:#ffc9de" href="login.php?peran=admin">Login Admin<small>Pemilik / pengelola</small></a></div>
<div class="col-12 col-md-4"><a class=pk style="background:#e5dbff" href="login.php?peran=desain">Login Tim Desain<small>Desain & revisi</small></a></div>
<div class="col-12 col-md-4"><a class=pk style="background:#d0ebff" href="login.php?peran=pengrajin">Login Pengrajin<small>Proses produksi</small></a></div></div></div></body></html>
