<?php


$Servername = '127.0.0.1:3307';
$username = 'root';
$password = '';
$db = 'emp1';


$Pik = mysqli_connect($Servername, $username, $password, $db);

if($Pik){
    // echo "Connection successful";
    ?>
    <script>
        alert("Connection successful");
    </script>
 
 <?php
}else{
    die("No Connection". mysqli_connect_error());

} 



?>

















