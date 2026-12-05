<?php require 'inc.php';$e='';
if($_POST){$n=trim($_POST['nama']);$u=trim($_POST['username']);$p=$_POST['password'];$t=tel($_POST['telp']);$a=trim($_POST['alamat']);
 if(!empty($_POST['web']))$e='Permintaan ditolak.';
 elseif($n===''||$u===''||$p===''||$a==='')$e='Data wajib diisi';
 elseif(!preg_match('/^[A-Za-z0-9_.]{4,30}$/',$u))$e='Username 4-30 karakter: huruf, angka, titik, atau garis bawah';
 elseif(strlen($p)<8)$e='Password minimal 8 karakter';
 elseif($p!==$_POST['password2'])$e='Konfirmasi password tidak sama';
 elseif(strlen($t)<9||strlen($t)>15)$e='Nomor telepon harus 9-15 angka';
 elseif(q("SELECT 1 FROM pengguna WHERE username=?",[$u]))$e='Username sudah dipakai';
 else{q("INSERT INTO pengguna(nama,username,password,role,status_akun,alamat,no_telepon) VALUES(?,?,?,'pembeli','aktif',?,?)",[$n,$u,password_hash($p,PASSWORD_DEFAULT),$a,$t]);flash('Akun berhasil dibuat. Silakan masuk.');go('login.php?peran=pembeli');}}
pub('Buat Akun Baru');if($e)echo "<div class='alert alert-danger'>".h($e)."</div>";?>
<div class=card2><form method=post><input name=web style="display:none" tabindex=-1 autocomplete=off><div class=row>
<div class="col-md-6 mb-3"><label class=form-label>Nama lengkap</label><input name=nama class=form-control value="<?=h($_POST['nama']??'')?>"></div><div class="col-md-6 mb-3"><label class=form-label>No. telepon / WhatsApp</label><input name=telp class=form-control value="<?=h($_POST['telp']??'')?>"></div>
<div class="col-md-4 mb-3"><label class=form-label>Username</label><input name=username class=form-control value="<?=h($_POST['username']??'')?>"></div><div class="col-md-4 mb-3"><label class=form-label>Password (min. 8)</label><input type=password name=password class=form-control></div><div class="col-md-4 mb-3"><label class=form-label>Ulangi password</label><input type=password name=password2 class=form-control></div></div>
<label class=form-label>Alamat</label><textarea name=alamat class="form-control mb-3"><?=h($_POST['alamat']??'')?></textarea><button class="btn btn-g">Daftar</button> <a href=index.php class="btn btn-light">Batal</a></form></div><?php pubbot();
