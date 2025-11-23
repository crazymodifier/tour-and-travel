<?php
    if (isset($_POST['action']) && $_POST['action'] === 'login') {
        // Include database connection
        require_once '../config.php';

        // Get form data
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        // $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // print_r($hashed_password);die;
        // Basic validation
        if (empty($email) || empty($password)) {
            die('All fields are required.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die('Invalid email format.');
        }

        // Check if user exists
        $stmt = $conn->prepare("SELECT user_id, first_name, last_name, role, password FROM users WHERE email = ? AND is_active = 1 ");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();  

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($user_id, $first_name, $last_name, $role, $db_hashed_password);

            $stmt->fetch();

            if (!password_verify($password, $db_hashed_password)) {
                die('Invalid email or password.');
            }
            // Set session variables
            session_start();
            $_SESSION['user_id'] = $user_id;
            $_SESSION['first_name'] = $first_name;
            $_SESSION['last_name'] = $last_name;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $role;

            // Redirect to dashboard or homepage
            header('Location: /tour-and-travel/user/dashboard.php');
            exit();
        } else {
            die('Invalid email or password.');
        }
    } else {
        die('Invalid request.');
    }