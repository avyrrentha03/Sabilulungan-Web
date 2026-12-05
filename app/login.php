
<?php require 'inc.php';

$P=[
    'admin'=>['pengelola','Admin / Pemilik','admin'],
    'pengrajin'=>['pengrajin','Pengrajin','pengrajin1'],
    'pembeli'=>['pembeli','Pembeli','pembeli1']
];

$k=$_GET['peran']??'';
if(!isset($P[$k]))go('index.php');
[$role,$lbl,$demo]=$P[$k];
$e='';

if($_POST){
 $u=trim($_POST['username']??'');
 $p=$_POST['password']??'';

 if(($_SESSION['lg']??0)>=5&&time()-($_SESSION['lgt']??0)<300)
 $e='Terlalu banyak percobaan. Coba lagi dalam beberapa menit.';
 elseif($u===''||$p==='')
 $e='Data wajib diisi';
 else{
  $a=q("SELECT * FROM pengguna WHERE username=?",[$u])[0]??null;

  if(!$a||!password_verify($p,$a['password'])){
   $_SESSION['lg']=($_SESSION['lg']??0)+1;
   $_SESSION['lgt']=time();
   error_log("Login gagal: $u");
   $e='Username atau password salah';
  }
  elseif($a['status_akun']!='aktif')
  $e='Akun belum terverifikasi atau nonaktif. Hubungi pengelola.';
  elseif($a['role']!=$role)
  $e="Akun ini bukan akun $lbl. Gunakan halaman login yang sesuai.";
  else{
   session_regenerate_id(true);
   unset($a['password']);
   $_SESSION['u']=$a;
   $_SESSION['lg']=0;
   go('index.php');
  }
 }
}
?>
