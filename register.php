<?php
include "db.php";

if(isset($_POST['register'])){

    $staff_id = $_POST['staff_id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO admins (staff_id, username, email, password)
            VALUES ('$staff_id', '$username', '$email', '$password')";

    if($conn->query($sql) === TRUE){
        echo "<script>
        alert('Registration Successful');
        window.location.href='admin_auth.html';
        </script>";
    }
    else{
        echo "Error: ".$conn->error;
    }

}

?>