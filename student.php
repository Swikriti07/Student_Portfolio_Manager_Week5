<h2>Students</h2>

<?php
if (!file_exists('students.txt')) {
    echo "No data";
    exit;
}

foreach (file('students.txt') as $line) {
    [$name, $email, $subject] = explode(',', trim($line));
    echo "<p>$name - $email - $subject</p>";
}
?>
