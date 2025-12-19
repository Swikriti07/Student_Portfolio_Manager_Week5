<?php require 'function.php'; ?>
<h1>Add Student</h1>

<form method="POST">
    Name:<br>
    <input type="text" name="name" placeholder="Enter Name"><br><br>

    Email:<br>
    <input type="text" name="email" placeholder="Enter Email"><br><br>

    Skills (comma-separated):<br>
    <input type="text" name="skills"><br><br>

    <button type="submit">Save Student</button>
</form>


<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
	try{
		if(empty($_POST['name'])||empty($_POST['email'])||empty($_POST['skills'])){
			throw new Exception('All fields required');
		}
		if(!validateEmail($_POST['email'])){
			throw new Exception('Invalid email');
		}
		saveStudent(
			formatName($_POST['name']),$_POST['email'],cleanSkills($_POST['skills'])
		);
		echo 'Saved successfully';
	}catch(Exception $e){
		echo $e->getMessage();
	}
}
?>