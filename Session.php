<?php
// Anza session
session_start();

// Weka vigezo vya session
$_SESSION['username'] = 'student';
$_SESSION['role'] = 'teacher';

// Onyesha vigezo vya session
echo 'Username: ' . $_SESSION['username'] . "<br>";
echo 'Role: ' . $_SESSION['role'] . "<br>";

// Mfano wa kumaliza session
// session_destroy();

?>
