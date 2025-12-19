<h2>Students</h2>
<?php
if(file_exists('students.txt')){
	foreach(file('students.txt') as $line){
		list($n,$e,$s)=explode(',',$line);
		echo "<p>$n - $e - [$s]</p>";
	}
}else{
	echo 'No data';
}
?>