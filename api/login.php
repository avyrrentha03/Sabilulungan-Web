<?php require 'inc.php';$e='';
if($_POST){$u=trim($_POST['username']??'');$p=$_POST['password']??'';
 if($u===''||$p==='')$e='Data wajib diisi';
 else{$a=q("SELECT * FROM pengguna WHERE username=?",[$u])[0]??null;
  if(!$a||!password_verify($p,$a['password'])){error_log("Login gagal: $u");$e='Username atau password salah';}
  elseif($a['status_akun']!='aktif')$e='Akun belum terverifikasi atau nonaktif. Hubungi pengelola.';
  else{session_regenerate_id(true);$_SESSION['u']=$a;go('index.php');}}}
?><!doctype html><html lang=id><head><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>Masuk - Sabilulungan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel=stylesheet>
<style>body{min-height:100vh;display:flex;align-items:center;justify-content:center;background:linear-gradient(160deg,#d3f9d8,#ffdeeb,#ffe8cc)}.bx{background:#fff;border-radius:20px;padding:32px;width:100%;max-width:400px;box-shadow:0 8px 30px #0002}.btn-g{background:#12d18e;color:#fff;border:0}</style></head><body><div class=bx>
<h4 class="fw-bold text-center" style="color:#0ca678">🧵 Rumah Tenun Sutra Sabilulungan</h4><p class="text-center text-muted">Sistem Pencatatan dan Pemantauan Pesanan Produksi</p>
<?php if($e)echo "<div class='alert alert-danger'>".h($e)."</div>"?>
<form method=post><label class=form-label>Username</label><input name=username class="form-control mb-3" value="<?=h($_POST['username']??'')?>"><label class=form-label>Password</label><input type=password name=password class="form-control mb-3"><button class="btn btn-g w-100">Masuk</button></form>
<small class="text-muted d-block mt-3">Demo: admin / pembeli1 / pengrajin1 (password: <code>password</code>)</small></div></body></html>
