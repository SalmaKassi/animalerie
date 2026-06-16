<?php
session_start();
session_destroy();
header('Location: index.php'); // chemin relatif OK
exit;