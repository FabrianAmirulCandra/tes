<?php
session_start();
session_unset();
session_destroy();
// kembali ke home
header('Location: login.php');
exit;
