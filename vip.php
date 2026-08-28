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
					<th><center><b>ID</b></center></th>
					<th><center><b>Login</b></center></th>
					<th><center><b>Senha</b></center></th>
					<th><center><b>Sexo</b></center></th>
					<th><center><b>E-Mail</b></center></th>
					<th><center><b>GM Level</b></center></th>
					<th><center><b>Status</b></center></th>
					<th><center><b>Detalhes</b></center></th>
					<th><center><b>Editar</b></center></th>
					<th><center><b>Excluir</b></center></th>
					</center>
				</thead>
				<tbody>";
		while ($userinfo = fscanf($fp, "%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\t%s\n")) {
		list ($id, $login, $senha, $sexo, $email, $gmlvl, $stats, $unban, $expira, $nlogins, $lastlogin, $lastloginip, $repetir) = $userinfo;
		if($unban == 0){
			$unban = "Nunca foi Banido";
			$expira = $unban;
		}
		if($nlogins == 0){
			$nlogins = "Nunca Logou";
			$lastlogin = $nlogins;
			$lastloginip = $nlogins;
			$repetir = $nlogins;
		}
		switch ($gmlvl){
			case 0:
			$lvlgm = "Usuario";
			break;

			case 10:
			$lvlgm = "VIP";
			break;

			case 20:
			$lvlgm = "Ajudante";
			break;

			case 30:
			$lvlgm = "Moderador LV1";
			break;

			case 40:
			$lvlgm = "Moderador LV2";
			break;

			case 50:
			$lvlgm = "Moderador LV3";
			break;

			case 60:
			$lvlgm = "Game Master LV1";
			break;

			case 70:
			$lvlgm = "Game Master LV2";
			break;

			case 80:
			$lvlgm = "Game Master LV3";
			break;

			case 90:
			$lvlgm = "Administrador";
			break;

			case 99:
			$lvlgm = "Dono";
			break;
		}
		if($login == "%newid%"){
			exit;
		}
		if($gmlvl == 10){
			echo "
			<form method='post' action='form_contas.php'>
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
			<td><input class='form-control' type='text' value='".$lvlgm."' id='".$lvlgm."' readonly></input></td>
			<td><input class='form-control' type='number' value='".intval($stats)."' id='".intval($stats)."'></input></td>
			<td>
				<button class='btn btn-primary' type='button' data-bs-toggle='collapse' data-bs-target='#detalhes_" . $id . "' aria-expanded='false' aria-controls='detalhes_" . $id . "'>
    			Expandir
  			</button>
			</td>
			<td>
			<button class='btn btn btn-success' type='submit' data-bs-toggle='collapse' data-bs-target='#detalhes_" . $id . "' aria-expanded='false' aria-controls='detalhes_" . $id . "'>
				<i class='mdi mdi-account-edit'></i>
			</button>
			</form>
			</td>
			<td>
			<form method='post' action='del_contas.php'>
			<button class='btn btn-danger' type='submit' data-bs-toggle='collapse' data-bs-target='#detalhes_" . $id . "' aria-expanded='false' aria-controls='detalhes_" . $id . "'>
				<i class='mdi mdi-delete'></i>
			</button>
			</form>
			</td>
			</tr>
			<tr>
				<td colspan='10'>
				<div class='collapse' id='detalhes_" . $id . "'>
					<div class='card card-body'>
						<table>
							<thead>
								<th>Data do Ultimo Banimento</th>
								<th>Data de Retorno do Banimento</th>
								<th>Quantas vezes Fez Login</th>
								<th>Data do Ultimo Login</th>
								<th>Horario do Ultimo Login</th>
								<th>IP do Ultimo Login</th>
							</thead>
							<tbody>
							<td>" . $unban . "</td>
							<td>" . $expira . "</td>
							<td>" . $nlogins . "</td>
							<td>" . $lastlogin . "</td>
							<td>" . $lastloginip . "</td>
							<td>" . $repetir . "</td>
							</tbody>
						</table>
					</div>
				</div>
				</td>
			</tr>
			";
			$i++;
			}
		}
		echo "</tbody></table></div>";
		fclose($fp);
		include('footer.php');
		?>
