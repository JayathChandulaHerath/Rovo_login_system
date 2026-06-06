<?php
if (isset($_POST["submit"])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $passwordReenter = $_POST['reenterpassword'];

    require_once 'dbh.inc.php';
    require_once 'functions.inc.php';

    $emptyInput = emptyInputsSignup($firstname, $lastname, $email, $username, $password, $passwordReenter);
    $invalidUsername = invalidUsername($username);
    $invalidEmail = invalidEmail($email);
    $passswordMatch = passwordMatch($password, $passwordReenter);
    $usernameExists = usernameExists($conn, $username); 
    $emailExists = emailExists($conn, $email);

    if ($emptyInput !== false) {
        header("Location:../signup.php?error=emptyinput");
        exit();
    }

    if ($invalidUsername !== false) {
        header("Location:../signup.php?error=invalidusername");
        exit();
    }

    if ($invalidEmail !== false) {
        header("Location:../signup.php?error=invalidemail");
        exit();
    }

    if ($passswordMatch !== false) {
        header("Location:../signup.php?error=passwordsdontmatch");
        exit();
    }

    if ($usernameExists !== false) {
        header("Location:../signup.php?error=usernameexists");
        exit();
    }

    if ($emailExists !== false) {
        header("Location:../signup.php?error=emailexists");
        exit();
    }

    //loginUser($username, $password);

}else {
    header('Location:../login.php');
}

createUser($conn, $firstname, $lastname, $email, $username, $password);