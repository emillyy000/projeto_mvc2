<?php
$email = $email ?? '';
$csrf = $csrf ?? csrf_token();
require __DIR__ . '/../auth/login.php';
