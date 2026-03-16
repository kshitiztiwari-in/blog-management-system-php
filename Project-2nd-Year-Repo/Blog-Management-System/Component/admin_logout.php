<?php

include 'connection.php';

session_start();
session_unset();
session_destroy();

header('location:../Admin/dashboard/admin_login.php');

?>