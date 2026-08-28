<?php
include __DIR__ . '/config.php';

if (empty($_FILES['save']['tmp_name'])) {
	echo '<pre>Erro: nenhum arquivo enviado.</pre>';
	exit;
}

$uploadfilename = basename((string) $_FILES['save']['name']);
$uploadfile = $caminho . $uploadfilename;
$tempfile = $_FILES['save']['tmp_name'];

if (move_uploaded_file($tempfile, $uploadfile)) {
	$_SESSION['arquivo'] = $uploadfilename;
	header('Location: index.php');
	exit;
}

echo '<pre>Erro ao mover o arquivo enviado.</pre>';
