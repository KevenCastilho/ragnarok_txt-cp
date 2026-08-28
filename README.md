# Ragnarok TXT CP

# Ragnarok TXT CP — Painel Admin Flat-File para Servidor Ragnarok Online (rAthena/Hercules)

    27 de março de 2026

  Painel administrativo web para servidor Ragnarok Online baseado em arquivos texto (`account.txt`). **12 arquivos PHP** procedural, autenticação via session, armazenamento em **flat file TSV (tab-separated values) 14 colunas** — compatível nativo com `account.txt` do rAthena/Hercules txt. Role-based access (11 níveis: Usuário → Dono), Bootstrap 5.1.3 + Material Design Icons CDN. Zero banco de dados, zero framework, zero composer. Deploy: PHP 8.x + session apenas.

## Arquitetura: MPA PHP Procedural + Flat-File TSV

```
0-POC/Ragnarok_TXT_CP/
├── index.php          # Login form
├── check.php          # Auth: file_get_contents + fscanf TSV → $_SESSION['Acc_Array']
├── painel.php         # Dashboard principal: tabela contas editável
├── header.php         # Navbar + role-based menu + auth guard
├── footer.php
├── contas.php         # Placeholder (lvl≥50)
├── configurar.php     # Seletor arquivo account.txt
├── file.php           # Upload/seleção arquivo
├── vip.php            # Placeholder (lvl≥80)
├── gm.php             # Placeholder (lvl≥90)
├── sobre.php          # Info
├── logout.php         # session_destroy
├── config.php         # $caminho absoluto, session_start, valida $_SESSION['arquivo']
└── style.css          # Custom CSS mínimo
# Pastas: arquivos/ (backups), save/ (server files backup)
```

  Fluxo: `index.php` → `check.php` (POST, parse TSV, monta `Acc_Array`, seta session) → `painel.php` (dashboard). `header.php` tem guard clause: verifica `$_SESSION['login']`/`$_SESSION['senha']`, redireciona login se ausente. Menu condicional por `lvl` (gmlvl).

## Flat-File Storage: account.txt TSV (14 Campos)

```
# Formato rAthena/Hercules txt nativo
id	login	senha	sexo	email	gmlvl	stats	unban	expira	nlogins	lastlogin	lastloginip	repetir
2000001	admin	123456	M	admin@server.com	99	0	0	0	15	2024-01-15 10:30	192.168.1.1	0
2000002	player1	abc123	F	player@email.com	0	0	0	0	5	2024-01-14 18:22	192.168.1.50	0
```

  Parsing via `fscanf` com formato fixo:

```
$handle = fopen($arquivo, 'r');
while (fscanf($handle, "%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\n",
  $id, $login, $senha, $sexo, $email, $gmlvl, $stats, $unban, $expira,
  $nlogins, $lastlogin, $lastloginip, $repetir) === 13) {
  // monta array
}
fclose($handle);
```

### 14 Campos

    CampoDescrição

      idAccount ID numérico
      loginNome de usuário
      senhaSenha **plaintext**
      sexoS/M/F
      emailE-mail
      gmlvlNível GM (0-99)
      statsStatus banimento (0=nunca banido)
      unbanData unban
      expiraExpiração conta
      nloginsTotal logins
      lastloginÚltimo login timestamp
      lastloginipIP último login
      repetirFlag repetição

## Role-Based Access: 11 Níveis (lvl/gmlvl)

    gmlvlLabelAcesso Menu

      0UsuárioInício, Sobre, Deslogar
      10VIP+ VIP
      20Ajudante—
      30Mod LV1—
      40Mod LV2—
      50Mod LV3+ Jogadores (contas.php)
      60GM LV1—
      70GM LV2—
      80GM LV3+ VIP
      90Administrador+ STAFF (gm.php)
      99DonoTotal

```
// header.php — Menu condicional
if ($_SESSION['Acc_Array']['lvl'] >= 50) echo 'Jogadores';
if ($_SESSION['Acc_Array']['lvl'] >= 80) echo 'VIP';
if ($_SESSION['Acc_Array']['lvl'] >= 90) echo 'STAFF';
```

## Dashboard (painel.php): Tabela Editável + Detalhes Expansíveis

    - 10 colunas: ID, Login, Senha, Sexo (select S/M/F), E-Mail, GM Level (label legível), Status (textual: "Nunca foi Banido/Nunca Logou" ou datas/IPs), Detalhes (collapse), Editar, Excluir

    - **GM Level display:** switch case mapeia numérico → label (11 níveis)

    - **Status:** `stats == 0` → "Nunca foi Banido/Nunca Logou", senão mostra dados

    - **Detalhes:** Bootstrap Collapse (`data-bs-toggle="collapse"`) expande sub-tabela: banimento, expiração, nlogins, lastlogin, lastloginip, repetir

    - **Editar:** form inline POST → `form_contas.php` (não encontrado nos arquivos)

    - **Excluir:** form inline POST → `del_contas.php` (não encontrado nos arquivos)

## Configuração & Backups

    - `config.php`: define `$caminho` absoluto hardcoded (`/home/gruposip/kdmc.ml/...`), `session_start()`, valida `$_SESSION['arquivo']`

    - **Bug linha 9:** `fopen("$caminho . $arquivo")` — concatena caminho duas vezes

    - Backups timestamped em `save/`: `storage.txt, scdata.txt, pet.txt, homun.txt, party.txt, mapreg.txt, hotkeys.txt, g_storage.txt, guild.txt, accreg.txt, friends.txt, castle.txt, athena_backup.txt`

## Deploy

    1. Apache/Nginx + PHP 8.x + session

    2. Pastas `arquivos/` e `save/` writable

    3. Editar `config.php` com caminho real do `account.txt`

    4. DocumentRoot na pasta do projeto

## Limitações Críticas (Bloqueiam Produção Real)

    - **Senhas plaintext no arquivo E na sessão** — `$_SESSION['Acc_Array']` guarda senha; arquivo `account.txt` sem hash. Qualquer vazamento = contas comprometidas

    - **fscanf frágil** — formato fixo 13 campos tab-separated; quebra se campo contém tab ou quebra de linha

    - **`form_contas.php` e `del_contas.php` não existem** — edição/exclusão incompletas

    - **`$caminho` hardcoded** — não portável entre ambientes

    - **Bug `config.php` linha 9** — concatenação dupla caminho

    - **Zero CSRF protection** — forms POST vulneráveis

    - **Zero rate limiting** — login brute-forceável

    - **XSS potencial** — `echo` dados do arquivo sem `htmlspecialchars()`

    - **Session fixation** — não regenera ID após login

    - **Sem prepared statements** — N/A (flat file), mas parsing inseguro

    - **Bootstrap/Material Icons CDN** — não funciona offline

  Painel legacy funcional para admin rápido de servidor RO txt-based. Para versão real: migrar para SQL (rAthena/Hercules suportam MySQL/PostgreSQL), `password_hash()`, prepared statements, CSRF tokens, rate limiting, .env para config, validação/sanitização input, regeneração session, testes, CI/CD. Verificar licença rAthena/Hercules para uso comercial.

    Autor: Keven Castilho (kevencastilho.github.io). Mar/2026. PHP 8.x procedural + flat-file TSV (account.txt rAthena/Hercules compatível) + Bootstrap 5.1.3/Material Design Icons 6.6.96 CDN. Zero DB, zero framework, zero composer. Role-based UI 11 níveis.

