<?php
    //hash password dengan bcrypt

    $password = 'mypassword123';
    $hashed_password= password_hash($password, PASSWORD_BCRYPT);
    
    //echo $hashed_password;

    if(password_verify('mypassword123456', $hashed_password)) {
        echo" password is valid";
    } else {
        echo " invalid password";
    }

?>