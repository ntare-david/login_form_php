<?php
require("../model/db.php");
if(isset($_POST['submit'])){
    $username=$_POST['username'];
    $password=$_POST['password'];

    // Check if username already exists
    $check_sql = "SELECT username FROM shopkeeper WHERE username=?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $username);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    
    if($result->num_rows > 0){
        header("Location: ../view/register.php?error=Username already exists");
        exit();
    }

    $sql="INSERT INTO shopkeeper(username,password) VALUES (?,?)";
    $stmt=$conn->prepare($sql);
    if($stmt){
        $stmt->bind_param("ss",$username,$password);
        if($stmt->execute()){
            header("Location: ../view/login.php?success=Registration successful");
            exit();
        } else {
            header("Location: ../view/register.php?error=Registration failed");
            exit();
        }
    }
}
?>