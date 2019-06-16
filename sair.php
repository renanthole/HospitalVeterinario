<?php

$login_cookie = $_COOKIE['login'];

setcookie('login', '');

header("Location: ./Login.php");

?>