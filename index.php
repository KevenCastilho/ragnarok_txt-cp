<?php

include('config.php');

?>
<html>
	<head>
		<title>Ragnarok TXT CP</title>
		<link href="style.css" rel="stylesheet">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
		<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
	</head>
	<body>
		<div class="container">
		<div class="logo"></div>
		<div class="painel">
			<h2>Painel Admin - Login</h2>
			<center>
			<form method="POST" action="check.php" autocomplete="off">
				<div class="container py-5">
					<div class="row">
						<div class="col-12 mb-3">
							<label for="login">Login </label>
							<input type="text" name="login" placeholder="Digite seu login aqui..." />
						</div>
						<div class="col-12 mb-3">
							<label for="senha">Senha </label>
							<input type="password" name="senha" placeholder="Sua senha aqui..." />
						</div>
						<div class="col mb-3">
							<input type="submit" name="submit" value="Entrar  " />
						</div>
					</div>
				</div>
			</center>
									<?php
										if(isset($_SESSION['fail'])){
											$fail = $_SESSION['fail'];
										} else {
											$fail = "";
										}
										echo $fail;
									?>
			</form>
		</div>
		</div>
	</body>
</html>
