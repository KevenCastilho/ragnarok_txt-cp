<html>
	<head>
		<title>Accounts.txt</title>
	<style>
		table{
			width:100%;
			border-collapse: collapse;
		}
		td {
			height:100%;
			text-align:center;
		}
	</style>
	</head>
	<body>
<?php

$arquivo = "account.txt";
$fp = fopen("$arquivo", "r+");
$i=0;
$S="S";
$M="M";
$F="F";
echo "<table border='1' cellpadding='0' cellspacing='10'>
		<tr>
			<td><b>ID</b></td>
			<td><b>Login</b></td>
			<td><b>Senha</b></td>
			<td><b>Sexo</b></td>
			<td><b>E-Mail</b></td>
			<td><b>GM Level</b></td>
			<td><b>Status</b></td>
			<td><b>unban time</b></td>
			<td><b>expiration time</b></td>
			<td><b>N? de logins</b></td>
			<td><b>Ultimo Login (data)</b></td>
			<td><b>Ultima Login (hora)</b></td>
			<td><b>Ultimo Login (ip)</b></td>
		</tr>";
while ($userinfo = fscanf($fp, "%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\n")) {
list ($id, $login, $senha, $sexo, $email, $gmlvl, $stats, $unban, $expira, $nlogins, $lastlogin, $lastloginip, $repetir) = $userinfo;
echo "<tr><td><input type='number' value='".$id."' id='".$id."'></input></td>".
"<td><input type='text' value='".$login."' id='".$login."'></input></td>".
"<td><input type='text' value='".$senha."' id='".$senha."'></input></td><td>";
if(strpos($sexo,$S) !== false){
	echo "<select name='".$sexo."' id='".$sexo."'><option value='S' selected>Sem Sexo</option><option value='M'>Masculino</option><option value='F'>Feminino</option></select>";
} elseif (strpos($sexo,$M) !== false){
	echo "<select name='".$sexo."' id='".$sexo."'><option value='S'>Sem Sexo</option><option value='M' selected>Masculino</option><option value='F'>Feminino</option></select>";
} elseif (strpos($sexo,$F) !== false) {
	echo "<select name='".$sexo."' id='".$sexo."'><option value='S'>Sem Sexo</option><option value='M'>Masculino</option><option value='F' selected>Feminino</option></select>";
};
//"<td><select name='".$sexo."' id='".$sexo."'><option value='S'>Sem Sexo</option><option value='M'>Masculino</option><option value='F'>Feminino</option></select></td>".
echo 
"</td><td><input type='email' value='".$email."' id='".$email."'></input></td>".
"<td><input type='number' value='".$gmlvl."' id='".$gmlvl."'></input></td>".
"<td><input type='number' value='".$stats."' id='".$stats."'></input></td>".
"<td><input type='date' value='".$unban."' id='".$unban."'></input></td>".
"<td><input type='date' value='".$expira."' id='".$expira."'></input></td>".
"<td><input type='number' value='".$nlogins."' id='".$nlogins."'></input></td>".
"<td><input type='date' value='".$lastlogin."' id='".$lastlogin."'></input></td>".
"<td><input type='time' value='".$lastloginip."' id='".$lastloginip."'></input></td>".
"<td><input type='text' value='".$repetir."' id='".$repetir."'></input></td></tr>";
$i++;
}
echo "</table>";
fclose($fp);

?>
	</body>
</html>