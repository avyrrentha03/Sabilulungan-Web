<?php session_start();session_destroy();header('Location: login.php');
<?php require 'inc.php';$_SESSION=[];session_destroy();header('Location: index.php');
