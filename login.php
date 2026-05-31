<?php
session_start();
include "db.php";

if(isset($_POST['login'])){

    $staff_id = $_POST['staff_id'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins 
            WHERE staff_id='$staff_id' 
            AND password='$password'";

    $result = $conn->query($sql);

    if($result->num_rows > 0){

        $_SESSION['staff_id'] = $staff_id;

        header("Location: dashboard.php");
    }
    else{
        echo "<script>
        alert('Invalid Staff ID or Password');
        window.location.href='admin_auth.html';
        </script>";
    }

}
?>