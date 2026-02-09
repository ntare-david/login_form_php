<?php
session_start();
require("../model/db.php");

if(isset($_POST['submit'])){
    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
    
    $username = validate($_POST['username']);
    $password = validate($_POST['password']);

    if(empty($username)){
        header("Location: ../view/login.php?error=Username is required");
        exit();
    } else if(empty($password)){
        header("Location: ../view/login.php?error=Password is required");
        exit();
    } else {
        $sql = "SELECT * FROM shopkeeper WHERE username=? AND password=?";
        $stmt = $conn->prepare($sql);
        if($stmt){
            $stmt->bind_param("ss", $username, $password);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if($result->num_rows === 1){
                $row = $result->fetch_assoc();
                $_SESSION['username'] = $row['username'];
                $_SESSION['id'] = $row['id'];
                header("Location: ../view/dashboard.php");
                exit();
            } else {
                header("Location: ../view/login.php?error=Incorrect username or password");
                exit();
            }
        }
    }
}
?>