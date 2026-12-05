<?php require 'inc.php';need(['pengelola','pengrajin']);$u=$_SESSION['u'];$id=(int)($_GET['id']??$_POST['id']??0);
if($_POST){$t=$_POST['tahap']??'';$k=trim($_POST['ket']??'');                       // Algoritma Tabel 3.2
 if(!in_array($t,T))flash('Tahap produksi wajib dipilih','danger');
 elseif($k==='')flash('Keterangan wajib diisi','danger');
 else{q("INSERT INTO status_produksi(id_pesanan,id_pengrajin,tahap_produksi,keterangan) VALUES(?,?,?,?)",[$id,$u['id_pengguna'],$t,$k]);
  q("UPDATE pesanan SET status_pesanan=? WHERE id_pesanan=?",[$t=='Selesai'?'Selesai':'Produksi',$id]);flash('Pembaruan produksi berhasil disimpan');}
 go("produksi.php?id=$id");}
top($u['role']=='pengrajin'?'Pesanan Produksi':'Pemantauan Produksi');
if($id){$p=q("SELECT p.*,k.nama_motif,k.ukuran k_uk FROM pesanan p LEFT JOIN katalog k ON k.id_katalog=p.id_katalog WHERE p.id_pesanan=?",[$id])[0]??null;
 if($p){$d=q("SELECT * FROM desain WHERE id_pesanan=?",[$id])[0]??null;$rv=$d?q("SELECT * FROM revisi_desain WHERE id_desain=? ORDER BY tgl_revisi DESC",[$d['id_desain']]):[];$h=q("SELECT s.*,u.nama FROM status_produksi s JOIN pengguna u ON u.id_pengguna=s.id_pengrajin WHERE id_pesanan=? ORDER BY tgl_update DESC",[$id]);?>
<div class=card2><h6>Detail Motif — <?=no($id)?> <?=bd($p['status_pesanan'])?></h6>
<?php if($d){echo "<p><b>Custom:</b> ".h($d['deskripsi_motif'])."<br>Warna: ".h($d['warna'])." | Ukuran: ".h($d['ukuran'])." | Jumlah: {$p['jumlah']}<br>Referensi: <a href='uploads/".h($d['gambar_referensi'])."' target=_blank>lihat</a>";
 if($d['status_desain']!='Final')echo "<br><span class='badge text-bg-warning'>Menunggu desain final</span>";elseif($d['nama_file'])echo "<br>Desain final: <a href='uploads/".h($d['nama_file'])."' target=_blank>lihat</a>";
 echo "<br>Revisi terbaru: ".h($rv[0]['catatan_revisi']??'—')."</p>";}else echo "<p><b>".h($p['nama_motif'])."</b> — ".h($p['k_uk'])." — Jumlah: {$p['jumlah']}</p>";?>
<p>Catatan pembeli: <?=h($p['catatan']?:'—')?></p></div>
<?php if(!in_array($p['status_pesanan'],['Selesai','Dibatalkan'])){?><div class=card2><h6><?=$u['role']=='pengrajin'?'Update Proses':'Perbarui Status'?></h6><form method=post class=row><input type=hidden name=id value=<?=$id?>><div class="col-md-4 mb-2"><select name=tahap class=form-select><option value="">— Pilih tahap —</option><?php foreach(T as $x)echo "<option>$x</option>"?></select></div><div class="col-md-6 mb-2"><input name=ket class=form-control placeholder=Keterangan></div><div class="col-md-2 mb-2"><button class="btn btn-g w-100">Simpan</button></div></form></div><?php }?>
<div class=card2><h6>Riwayat Produksi</h6><?php if(!$h)echo "<small class=text-muted>Belum ada pembaruan.</small>";foreach($h as $x)echo "<p class=mb-1><b>".h($x['tahap_produksi'])."</b> <small class=text-muted>".h($x['tgl_update'])." oleh ".h($x['nama'])."</small><br>".h($x['keterangan'])."</p>"?></div><a href=produksi.php>← Kembali</a><?php bot();exit;}}
$r=q("SELECT p.*,u.nama,k.nama_motif,(SELECT tahap_produksi FROM status_produksi s WHERE s.id_pesanan=p.id_pesanan ORDER BY id_produksi DESC LIMIT 1) tahap FROM pesanan p JOIN pengguna u ON u.id_pengguna=p.id_pembeli LEFT JOIN katalog k ON k.id_katalog=p.id_katalog WHERE p.status_pesanan IN('Desain','Produksi') ORDER BY p.id_pesanan");
if(!$r)echo "<div class='alert alert-info'>".($u['role']=='pengrajin'?'Belum ada pesanan produksi':'Belum ada pesanan dalam produksi')."</div>";else{?>
<div class=card2><div class=table-responsive><table class="table align-middle"><tr><th>No</th><th>Pembeli</th><th>Motif</th><th>Jml</th><th>Tahap Terakhir</th><th>Status</th><th></th></tr><?php foreach($r as $x)echo "<tr><td>".no($x['id_pesanan'])."</td><td>".h($x['nama'])."</td><td>".h($x['nama_motif']??'Custom')."</td><td>{$x['jumlah']}</td><td>".h($x['tahap']??'—')."</td><td>".bd($x['status_pesanan'])."</td><td><a href='?id={$x['id_pesanan']}'>Detail</a></td></tr>"?></table></div></div><?php }bot();

<?php require 'inc.php';need(['pengelola','pengrajin']);$u=$_SESSION['u'];$id=(int)($_GET['id']??$_POST['id']??0);
if($_POST){$t=$_POST['tahap']??'';$k=trim($_POST['ket']??'');                       // Algoritma Tabel 3.2
 if(!in_array($t,T))flash('Tahap produksi wajib dipilih','danger');
 elseif($k==='')flash('Keterangan wajib diisi','danger');
 else{q("INSERT INTO status_produksi(id_pesanan,id_pengrajin,tahap_produksi,keterangan) VALUES(?,?,?,?)",[$id,$u['id_pengguna'],$t,$k]);
  q("UPDATE pesanan SET status_pesanan=? WHERE id_pesanan=?",[$t=='Selesai'?'Selesai':'Produksi',$id]);flash('Pembaruan produksi berhasil disimpan');}
 go("produksi.php?id=$id");}
top($u['role']=='pengrajin'?'Pesanan Produksi':'Pemantauan Produksi');
if($id){$p=q("SELECT p.*,k.nama_motif,k.ukuran k_uk FROM pesanan p LEFT JOIN katalog k ON k.id_katalog=p.id_katalog WHERE p.id_pesanan=?",[$id])[0]??null;
 if($p){$d=q("SELECT * FROM desain WHERE id_pesanan=?",[$id])[0]??null;$rv=$d?q("SELECT * FROM revisi_desain WHERE id_desain=? ORDER BY tgl_revisi DESC",[$d['id_desain']]):[];$h=q("SELECT s.*,u.nama FROM status_produksi s JOIN pengguna u ON u.id_pengguna=s.id_pengrajin WHERE id_pesanan=? ORDER BY tgl_update DESC",[$id]);?>
<div class=card2><h6>Detail Motif — <?=no($id)?> <?=bd($p['status_pesanan'])?></h6>
<?php if($d){echo "<p><b>Custom:</b> ".h($d['deskripsi_motif'])."<br>Warna: ".h($d['warna'])." | Ukuran: ".h($d['ukuran'])." | Jumlah: {$p['jumlah']}<br>Referensi: <a href='file.php?id=".h($d['gambar_referensi'])."' target=_blank>lihat</a>";
 if($d['status_desain']!='Final')echo "<br><span class='badge text-bg-warning'>Menunggu desain final</span>";elseif($d['nama_file'])echo "<br>Desain final: <a href='file.php?id=".h($d['nama_file'])."' target=_blank>lihat</a>";
 echo "<br>Revisi terbaru: ".h($rv[0]['catatan_revisi']??'—')."</p>";}else echo "<p><b>".h($p['nama_motif'])."</b> — ".h($p['k_uk'])." — Jumlah: {$p['jumlah']}</p>";?>
<p>Catatan pembeli: <?=h($p['catatan']?:'—')?></p></div>
<?php if(!in_array($p['status_pesanan'],['Selesai','Dibatalkan'])){?><div class=card2><h6><?=$u['role']=='pengrajin'?'Update Proses':'Perbarui Status'?></h6><form method=post class=row><input type=hidden name=id value=<?=$id?>><div class="col-md-4 mb-2"><select name=tahap class=form-select><option value="">— Pilih tahap —</option><?php foreach(T as $x)echo "<option>$x</option>"?></select></div><div class="col-md-6 mb-2"><input name=ket class=form-control placeholder=Keterangan></div><div class="col-md-2 mb-2"><button class="btn btn-g w-100">Simpan</button></div></form></div><?php }?>
<div class=card2><h6>Riwayat Produksi</h6><?php if(!$h)echo "<small class=text-muted>Belum ada pembaruan.</small>";foreach($h as $x)echo "<p class=mb-1><b>".h($x['tahap_produksi'])."</b> <small class=text-muted>".h($x['tgl_update'])." oleh ".h($x['nama'])."</small><br>".h($x['keterangan'])."</p>"?></div><a href=produksi.php>← Kembali</a><?php bot();exit;}}
$r=q("SELECT p.*,p.nama_pembeli nama,k.nama_motif,(SELECT tahap_produksi FROM status_produksi s WHERE s.id_pesanan=p.id_pesanan ORDER BY id_produksi DESC LIMIT 1) tahap FROM pesanan p LEFT JOIN katalog k ON k.id_katalog=p.id_katalog WHERE p.status_pesanan IN('Desain','Produksi') ORDER BY p.id_pesanan");
if(!$r)echo "<div class='alert alert-info'>".($u['role']=='pengrajin'?'Belum ada pesanan produksi':'Belum ada pesanan dalam produksi')."</div>";else{?>
<div class=card2><div class=table-responsive><table class="table align-middle"><tr><th>No</th><th>Pembeli</th><th>Motif</th><th>Jml</th><th>Tahap Terakhir</th><th>Status</th><th></th></tr><?php foreach($r as $x)echo "<tr><td>".no($x['id_pesanan'])."</td><td>".h($x['nama'])."</td><td>".h($x['nama_motif']??'Custom')."</td><td>{$x['jumlah']}</td><td>".h($x['tahap']??'—')."</td><td>".bd($x['status_pesanan'])."</td><td><a href='?id={$x['id_pesanan']}'>Detail</a></td></tr>"?></table></div></div><?php }bot();
