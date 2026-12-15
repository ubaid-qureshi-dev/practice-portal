<?php

session_start();    
require_once 'config.php';

if (($_POST['action'] ?? '') === 'signup') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';

    if ($name === '' || $email === '' || $password === '') {
        $_SESSION['signup_error'] = 'Please fill in all fields.';
        $_SESSION['active_form'] = 'signup-form';
        header('Location: index.php');
        exit();
    }

    $statement = $conn->prepare('SELECT id FROM users WHERE email = ?');
    $statement->bind_param('s', $email);
    $statement->execute();
    $statement->store_result();

    if ($statement->num_rows > 0) {
        $statement->close();
        $_SESSION['signup_error'] = 'Email already exists. Please use a different email.';
        $_SESSION['active_form'] = 'signup-form';
        header('Location: index.php');
        exit();
    }
    $statement->close();

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $statement = $conn->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
    $statement->bind_param('ssss', $name, $email, $hashedPassword, $role);

    if ($statement->execute()) {
        $_SESSION['login_error'] = 'Sign-up successful! You can now log in.';
        $_SESSION['active_form'] = 'login-form';
    } else {
        $_SESSION['signup_error'] = 'Sign-up failed. Please try again.';
        $_SESSION['active_form'] = 'signup-form';
    }
    $statement->close();
    header('Location: index.php');
    exit();
}

if (($_POST['action'] ?? '') === 'login') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $statement = $conn->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
    $statement->bind_param('s', $email);
    $statement->execute();
    $result = $statement->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $statement->close();
            header('Location: ' . ($user['role'] === 'admin' ? 'admin_dashboard.php' : 'user_dashboard.php'));
            exit();
        }
    }
    $statement->close();

    $_SESSION['login_error'] = 'Invalid email or password.';
    $_SESSION['active_form'] = 'login-form';
    header('Location: index.php');
    exit();
}
?>