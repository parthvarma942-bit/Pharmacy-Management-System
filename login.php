<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');// Your database connection file

if(isset($_POST['login_btn'])) {
    $pharmauser = $_POST['username'];
    $password = md5($_POST['password']);

    // 1. Check if user is a Pharmacist
    $query=mysqli_query($con,"select * from tblpharmacist where  UserName='$pharmauser' && Password='$password'");
    $ret=mysqli_fetch_array($query);

    if(mysqli_num_rows($query) > 0) {
        // User is a Pharmacist
        $_SESSION['user_role'] = 'pharmacist';
        header('Location: pharmacist/index.php'); // Redirect to Pharma folder
    } 
    else {
        // 2. If not Pharma, check if user is Admin
        $query_admin = "SELECT * FROM tbladmin WHERE username='$username' AND password='$password'";
        $result_admin = mysqli_query($conn, $query_admin);

        if(mysqli_num_rows($result_admin) > 0) {
            // User is Admin
            $_SESSION['user_role'] = 'admin';
            header('Location: admin/index.php'); // Redirect to Admin folder
        } 
        else {
            // 3. User not found in either table
            echo "Invalid Username or Password";
        }
    }
}
?>