<?php

require_once __DIR__ . "/utils/User.php";
require_once __DIR__ . "/utils/Validator.php";
$users = require_once __DIR__ . "/data/users.php";
include_once __DIR__ . "/utils/helpers.php";

use Utils\User;
use Utils\Validator as UserValidator;
use function Utils\printLine;
use function Utils\formatText;


$validator = new UserValidator();


foreach ($users as $userData) {


    $user = new User(
        $userData['username'],
        $userData['email'],
        $userData['password']
    );

    formatText($user->getProfile());

    echo "Username: " . $validator->validateUsername($user->username) . "<br>";
    echo "Email: " . $validator->validateEmail($user->email) . "<br>";
    echo "Password: " . $validator->validatePassword($user->password) . "<br>";

    printLine();
}
