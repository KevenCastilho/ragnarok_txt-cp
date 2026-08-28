<?php
	include('header.php');
?>
<div class="container">
	<form enctype="multipart/form-data" method="post" action="file.php">
		<div class="row pt-2">
			<div class="col-2">

			</div>
			<div class="col-3">
				<label class="form-label" style="font-size:23px;">Selecione seu arquivo <b>save.txt</b></label>
			</div>
			<div class="col">
				<input class="form-control" type="file" name="save" accept=".txt" required/>
			</div>
			<div class="col">
				<input type="submit" class="btn btn-danger" value="Enviar Arquivo" />
			</div>
		</div>
	</form>
</div>
<?php
	include('footer.php');
?>
