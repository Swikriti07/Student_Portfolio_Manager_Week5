<?php

function formatName($name){
    return trim($name);
}

function validateEmail($email){
    return strpos($email, '@') !== false;
}

function cleanSkills($skills){
    return explode(',', $skills);
}

function saveStudent($name, $email, $skills){
    file_put_contents(
        'students.txt',
        "$name,$email," . implode(',', $skills) . "\n",
        FILE_APPEND
    );
}

function uploadPortfolioFile($file){
    move_uploaded_file($file['tmp_name'], 'uploads/' . $file['name']);
    return $file['name'];
}
