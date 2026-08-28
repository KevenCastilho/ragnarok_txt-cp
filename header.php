<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
if((!isset ($_SESSION['login']) == true) and (!isset ($_SESSION['senha']) == true))
{
  unset($_SESSION['login']);
  unset($_SESSION['senha']);
  header('location:index.php');
}

$logado = $_SESSION['login'];
include('config.php');
$login = $_SESSION['login'];
?>
<html>
	<head>
		<title>Ragnarok TXT CP</title>
		<link href="style.css" rel="stylesheet">
		<link href="https://cdn.jsdelivr.net/npm/@mdi/font@6.6.96/css/materialdesignicons.min.css" rel="stylesheet" />
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
		<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
		<script src="font-awesome.js"></script>
	</head>
	<body>
		<div class="container">
		<div class="logo"></div>
		<center>
			<ul class="menu">
				<li class="menu">
					<a href="painel.php">Inicio</a>
				</li>
				<li class="menu">
					<a href="contas.php">Jogadores</a>
				</li>
				<li class="menu">
					<a href="vip.php">VIP</a>
				</li>
				<li class="menu">
					<a href="gm.php">STAFF</a>
				</li>
				<li class="menu">
					<a href="sobre.php">Sobre</a>
				</li>
			</ul>
		</center>
		<div class="painel">
			<div class="row titulo">
				<div class="col">
					Painel Admin - Contas
				</div>
				<div class="col">
					<p class="text-end">Olá <?php echo $login ?> !</p>
				</div>
			</div>
