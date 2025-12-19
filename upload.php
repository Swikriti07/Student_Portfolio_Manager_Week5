<?php require 'function.php'; ?>


<h2>Upload Portfolio</h2>
<form method="POST" enctype="multipart/form-data">
<input type="file" name="file"><br><br>
<button>Upload</button>
</form>


<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
	try{
		echo uploadPortfolioFile($_FILES['file']).' uploaded';
	}catch(Exception $e){
		echo $e->getMessage();
	}
}
?>