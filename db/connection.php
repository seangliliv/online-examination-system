<?php
    session_start();
    $servername = "localhost";
    $username = "root"; 
    $password = ""; 
    $dbName = "onlinetest";  
    $conn = mysqli_connect($servername, $username, $password, $dbName);

    // if(!$conn){
    //     die('Could not connect to Mysqli Server:' .mysqli_error());
    // }

?>