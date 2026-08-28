<?php
/**
 * Configuração base do Ragnarok TXT CP
 */

// Pasta onde ficam account.txt / saves (relativa ao projeto)
$caminho = __DIR__ . DIRECTORY_SEPARATOR . 'save' . DIRECTORY_SEPARATOR;

// Caminho absoluto alternativo (WAMP antigo) — só se a pasta local não existir
if (!is_dir($caminho)) {
	$alt = 'C:\\wamp64\\www\\test\\arquivos\\';
	if (is_dir($alt)) {
		$caminho = $alt;
	} else {
		@mkdir($caminho, 0775, true);
	}
}

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Arquivo de contas: sessão (upload) ou padrão account.txt
if (!empty($_SESSION['arquivo'])) {
	$arquivo_nome = basename((string) $_SESSION['arquivo']);
} else {
	$arquivo_nome = 'account.txt';
}

$arquivo = $caminho . $arquivo_nome;

// Se o arquivo configurado não existe, tenta account.txt na pasta save/
if (!is_file($arquivo) && is_file($caminho . 'account.txt')) {
	$arquivo = $caminho . 'account.txt';
	$arquivo_nome = 'account.txt';
}

// Redireciona para configurar só se não houver nenhum account legível
$script = basename((string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$skip_redirect = in_array($script, array('configurar.php', 'file.php', 'check.php'), true);
if (!is_file($arquivo) && !$skip_redirect) {
	header('Location: configurar.php');
	exit;
}
