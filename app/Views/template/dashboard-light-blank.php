<!DOCTYPE html>
<html lang="id">
	<head>
		<?php          
			include_once(APPPATH."Views/template/head.php");
		?>
	</head>
	<body id="kt_body" class="bg-body">
		<div class="d-flex flex-column flex-root">
			<?php echo $contents; ?>
		</div>
		<?php include_once(APPPATH."Views/template/script.php");?>
	</body>
</html>
