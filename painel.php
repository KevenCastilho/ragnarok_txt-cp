		<?php
	include('header.php');
		$arquivo = "account.txt";
		$fp = fopen("$arquivo", "r+");
		$i=0;
		$S="S";
		$M="M";
		$F="F";
		echo "
		<div class='table-responsive'>
		<table class='table'>
				<thead>
					<th><b>ID</b></th>
					<th><b>Login</b></th>
					<th><b>Senha</b></th>
					<th><b>Sexo</b></th>
					<th><b>E-Mail</b></th>
					<th><b>GM Level</b></th>
					<th><b>Status</b></th>
					<th><b>Data do Ban</b></th>
					<th><b>Fim do Ban</b></th>
					<th><b>Nº de logins</b></th>
					<th><b>Data do ultimo Login</b></th>
					<th><b>Hora do ultima Login</b></th>
					<th><b>Ip do Ultimo Login</b></th>
				</thead>
				<tbody>";
		while ($userinfo = fscanf($fp, "%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\n")) {
		list ($id, $login, $senha, $sexo, $email, $gmlvl, $stats, $unban, $expira, $nlogins, $lastlogin, $lastloginip, $repetir) = $userinfo;
		echo "
		<tr>
			<td>
				<input class='form-control id' type='number' value='".intval($id)."' id='".intval($id)."' readonly/>
			</td>
			<td>
				<input class='form-control acesso' type='text' value='".$login."' id='".$login."' />
			</td>
			<td>
				<input class='form-control acesso' type='text' value='".$senha."' id='".$senha."' />
			</td>
			<td>";
			switch($sexo){
				case $S:
					echo "
					<select class='form-select sexo' name='".$sexo."' id='".$sexo."'>
						<option value='S' selected>Sem Sexo</option>
						<option value='M'>Masculino</option>
						<option value='F'>Feminino</option>
					</select>";
				break;

				case $M:
					echo "
					<select class='form-select sexo' name='".$sexo."' id='".$sexo."'>
						<option value='S'>Sem Sexo</option>
						<option value='M' selected>Masculino</option>
						<option value='F'>Feminino</option>
					</select>";
				break;

				case $F:
					echo "
					<select class='form-select sexo' name='".$sexo."' id='".$sexo."'>
						<option value='S'>Sem Sexo</option>
						<option value='M'>Masculino</option>
						<option value='F' selected>Feminino</option>
					</select>";
				break;

				default:
				echo "
				<select class='form-select sexo' name='".$sexo."' id='".$sexo."'>
					<option value='S'>Sem Sexo</option>
					<option value='M'>Masculino</option>
					<option value='F'>Feminino</option>
				</select>";
				break;
			}
		//"<td><select name='".$sexo."' id='".$sexo."'><option value='S'>Sem Sexo</option><option value='M'>Masculino</option><option value='F'>Feminino</option></select></td>".
		echo
		"</td>
		<td><input class='form-control acesso' type='email' value='".$email."' id='".$email."'></input></td>
		<td><input class='form-control num' type='number' value='".intval($gmlvl)."' id='".intval($gmlvl)."'></input></td>
		<td><input class='form-control num' type='number' value='".intval($stats)."' id='".intval($stats)."'></input></td>
		<td><input class='form-control' type='date' value='".$unban."' id='".$unban."'></input></td>
		<td><input class='form-control' type='date' value='".$expira."' id='".$expira."'></input></td>
		<td><input class='form-control num' type='number' value='".intval($nlogins)."' id='".intval($nlogins)."' readonly></input></td>
		<td><input class='form-control' type='date' value='".$lastlogin."' id='".$lastlogin."' readonly></input></td>
		<td><input class='form-control' type='time' value='".$lastloginip."' id='".$lastloginip."' readonly></input></td>
		<td><input class='form-control ip' type='text' value='".$repetir."' id='".$repetir."' readonly></input></td></tr>";
		$i++;
		}
		echo "</tbody></table></div>";
		fclose($fp);
	include('footer.php');
		?>
