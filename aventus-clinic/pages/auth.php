<?php
session_start();
include '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'login') {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role'];
        
        try {
            if ($role === 'patient') {
                $stmt = $pdo->prepare("SELECT * FROM patients WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_phone'] = $user['phone'];
                    $_SESSION['user_role'] = 'patient';
                    header('Location: ../index.php');
                    exit;
                }
            } elseif ($role === 'doctor') {
                $stmt = $pdo->prepare("SELECT * FROM doctors WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = 'doctor';
                    header('Location: ../index.php');
                    exit;
                }
            } elseif ($role === 'admin') {
                $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_role'] = 'admin';
                    header('Location: ../index.php');
                    exit;
                }
            }
            
            // If we get here, login failed
            header('Location: ../index.php?error=invalid_credentials');
            exit;
        } catch (PDOException $e) {
            header('Location: ../index.php?error=database_error');
            exit;
        }
    } elseif ($action === 'register') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $id_type = $_POST['id_type'];
        $id_number = $_POST['id_number'];
        $face_registered = $_POST['face_registered'];
        
        try {
            $stmt = $pdo->prepare("INSERT INTO patients (name, email, phone, id_type, id_number, face_registered) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $email, $phone, $id_type, $id_number, $face_registered]);
            
            // Auto-login after registration
            $patient_id = $pdo->lastInsertId();
            $_SESSION['user_id'] = $patient_id;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_phone'] = $phone;
            $_SESSION['user_role'] = 'patient';
            
            header('Location: ../index.php?success=registration_complete');
            exit;
        } catch (PDOException $e) {
            header('Location: ../index.php?error=registration_failed');
            exit;
        }
    }
} elseif (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: ../index.php?success=logged_out');
    exit;
}
?>