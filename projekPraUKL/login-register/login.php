<?php

require_once '../includes/koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            if ($user['role'] === 'admin') {
                $_SESSION['is_admin'] = true;
                header("Location: ../admin/index.php");
                exit();
            } else {
                $_SESSION['is_admin'] = false;
                header("Location: ../users/index.php");
                exit();
            }
        } 
        else {
            // var_dump($password);
            // var_dump($user['password']);
            // var_dump(password_verify($password, $user['password']));
            
            // exit();
            $err_message = "Invalid password.".$user['password']. " vs " . $password;
            $_SESSION['error'] = $err_message;
            header("Location: ../login-register/login_form.php");
        }
    } else {
        $err_message = "No user found with that username.";
        $_SESSION['error'] = $err_message;
        header("Location: ../login-register/login_form.php");
    }

    $stmt->close();
}