<?php
include __DIR__ . '/config.php';

// session já iniciada em config.php

$login  = isset($_REQUEST['login'])  ? trim((string) $_REQUEST['login'])  : '';
$senha  = isset($_REQUEST['senha'])  ? trim((string) $_REQUEST['senha'])  : '';
$submit = isset($_REQUEST['submit']) ? $_REQUEST['submit'] : null;

if (!$submit && $_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: index.php');
	exit;
}

if ($login === '' && $senha === '') {
	$_SESSION['fail'] = 'Campo Nome e Senha Vazio.';
	header('Location: index.php');
	exit;
}
if ($login === '') {
	$_SESSION['fail'] = 'Campo Nome Vazio';
	header('Location: index.php');
	exit;
}
if ($senha === '') {
	$_SESSION['fail'] = 'Campo senha Vazio';
	header('Location: index.php');
	exit;
}

if (!isset($arquivo) || $arquivo === '' || !is_file($arquivo)) {
	$_SESSION['fail'] = 'Arquivo de contas não encontrado. Configure o save.';
	header('Location: configurar.php');
	exit;
}

$conteudo = file_get_contents($arquivo);
if ($conteudo === false) {
	$_SESSION['fail'] = 'Não foi possível ler o arquivo de contas.';
	header('Location: index.php');
	exit;
}

$logado = false;
$nivel = 0;
$nome = $login;

foreach (preg_split("/\r\n|\n|\r/", $conteudo) as $linha) {
	$linha = trim($linha);
	if ($linha === '' || strpos($linha, '%') === 0) {
		continue;
	}
	// account_id \t userid \t pass \t sex \t email \t level ...
	$cols = explode("\t", $linha);
	if (count($cols) < 3) {
		continue;
	}
	$userid = $cols[1];
	$pass   = $cols[2];
	if ($userid === $login && $pass === $senha) {
		$logado = true;
		$nome = $userid;
		$nivel = isset($cols[5]) ? (int) $cols[5] : 0;
		break;
	}
}

if ($logado) {
	$_SESSION['login'] = $login;
	$_SESSION['senha'] = $senha;
	$_SESSION['nivel'] = $nivel;
	unset($_SESSION['fail']);
	header('Location: painel.php');
	exit;
}

unset($_SESSION['login'], $_SESSION['senha'], $_SESSION['nivel']);
$_SESSION['fail'] = 'LOGIN FAIL';
header('Location: index.php');
exit;
