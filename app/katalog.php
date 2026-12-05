<?php require 'inc.php';need('pembeli');$k=trim($_GET['q']??'');$r=q("SELECT * FROM katalog WHERE nama_motif LIKE ?",["%$k%"]);
$g=['#4dabf7,#7048e8','#ffa94d,#ff6b6b','#69db7c,#12b886','#da77f2,#7048e8','#ffd43b,#fd7e14','#f783ac,#e64980'];top('Katalog');?>
<div class=hero><h3 class=fw-bold>Tenun sutra pilihan, dibuat dengan tangan.</h3><p>Pilih motif katalog atau ajukan desain sendiri.</p><a href=custom.php class="btn btn-light">Ajukan Desain Custom</a></div>
<form class="d-flex gap-2 mb-3"><input name=q value="<?=h($k)?>" class=form-control placeholder="Cari motif..."><button class="btn btn-g">Cari</button></form>
<?php if(!$r)echo "<div class='alert alert-warning'>Produk tidak ditemukan</div>"?>
<div class="row g-3"><?php foreach($r as $x){$bgi=$x['gambar']?"url(uploads/".h($x['gambar']).")":"linear-gradient(135deg,".$g[$x['id_katalog']%6].")";
echo "<div class='col-12 col-md-6 col-xl-4 mb-3'><div class=pc><div class=pi style='background-image:$bgi'>".h($x['nama_motif'])."</div><div class='p-3 d-flex flex-column flex-grow-1'><p class='small text-muted mb-1'>".h($x['deskripsi'])."</p><small>Ukuran: ".h($x['ukuran'])."</small><b class='fs-5 my-2'>".rp($x['harga'])."</b><a class='btn btn-g mt-auto' href='pesan.php?katalog={$x['id_katalog']}'>Pesan</a></div></div></div>";}?></div>
<?php bot();

<?php require 'inc.php';need('pembeli');$k=trim($_GET['q']??'');$r=q("SELECT * FROM katalog WHERE nama_motif LIKE ?",["%$k%"]);
$g=['#4dabf7,#7048e8','#ffa94d,#ff6b6b','#69db7c,#12b886','#da77f2,#7048e8','#ffd43b,#fd7e14','#f783ac,#e64980'];pub('Katalog');?>
<div class=hero><h3 class=fw-bold>Tenun sutra pilihan, dibuat dengan tangan.</h3><p>Pilih motif katalog atau ajukan desain sendiri.</p><a href=custom.php class="btn btn-light">Ajukan Desain Custom</a></div>
<form class="d-flex gap-2 mb-3"><input name=q value="<?=h($k)?>" class=form-control placeholder="Cari motif..."><button class="btn btn-g">Cari</button></form>
<?php if(!$r)echo "<div class='alert alert-warning'>Produk tidak ditemukan</div>"?>
<div class="row g-3"><?php foreach($r as $x){$bgi=$x['gambar']?"url(file.php?id=".h($x['gambar']).")":"linear-gradient(135deg,".$g[$x['id_katalog']%6].")";
echo "<div class='col-12 col-md-6 col-xl-4 mb-3'><div class=pc><div class=pi style='background-image:$bgi'>".h($x['nama_motif'])."</div><div class='p-3 d-flex flex-column flex-grow-1'><p class='small text-muted mb-1'>".h($x['deskripsi'])."</p><small>Ukuran: ".h($x['ukuran'])."</small><b class='fs-5 my-2'>".rp($x['harga'])."</b><a class='btn btn-g mt-auto' href='pesan.php?katalog={$x['id_katalog']}'>Pesan</a></div></div></div>";}?></div>
<?php pubbot();
