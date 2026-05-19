<?php
session_start();

$_SESSION['MYSQL_SERVEUR']='localhost';
$_SESSION['MYSQL_UTILISATEUR']='root';
$_SESSION['MYSQL_MOTDEPASSE']='';
$_SESSION['MYSQL_BASE']='appel_candidature';
session_write_close();

$mysql = new MySQLi($_SESSION['MYSQL_SERVEUR'],
            $_SESSION['MYSQL_UTILISATEUR'],
            $_SESSION['MYSQL_MOTDEPASSE'],
            $_SESSION['MYSQL_BASE']);


?>
