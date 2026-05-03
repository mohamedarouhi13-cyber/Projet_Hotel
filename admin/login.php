<?php
session_start();
require "../configue.php";
if($_SERVER['REQUEST_METHOD']== 'POST'){
    $email = $_POST['email'] ??  null;
    $password =$_POST['password'] ?? null;
    
    $sql = ("SELECT * FROM admin WHERE email = :email");
    $stmt = $conn->prepare($sql);
    $stmt->execute([':email' => $email]);
    $admin = $stmt->fetch();
    if($admin && $admin['email']){
       if(password_verify($password, $admin['password'])){
            $_SESSION['username'] = $admin['username'];
            $_SESSION['email'] = $email;
            header("location: dashboard.php");
            exit();
       } else {
            echo "<script> alert('Mot de passe incorrect !!'); window.location.href='login.php'</script>";
       }
    } else {
        echo "<script> alert('Email introuvable'); window.location.href='login.php'</script>" ;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="icon" type="image/png" href="../photo/icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #d4af37;
            --bg-dark: #0a0a0a;
            --text-light: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        .login-body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('../photo/sky.png') center/cover no-repeat fixed;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
 
        .logo {
            position: absolute;
            top: 30px;
            left: 20px;
            width: 120px;
            z-index: 10;
        }

        .login-container {
            background: rgba(26, 26, 26, 0.85); 
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 15px;
            border: 1px solid var(--primary); 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 400px;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        .login-container h2 {
            color: var(--primary);
            font-family: 'Cinzel', serif; 
            margin-bottom: 30px;
            font-size: 1.8rem;
        }

        .login-container input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            background: rgba(0, 0, 0, 0.5);
            border: 1px solid #333;
            border-radius: 8px;
            color: white;
            outline: none;
        }

        .login-container button {
            width: 100%;
            padding: 12px;
            background: var(--primary);
            color: #000;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            text-transform: uppercase;
        }
 
        @media (max-width: 768px) {
            .login-body {
                flex-direction: column;  
                justify-content: center;
                padding-top: 40px;
            }

            .logo {
                position: relative !important;  
                left: 0 !important;
                margin: 0 auto 30px auto !important;  
                display: block;
                width: 100px !important;
            }

            .login-container {
                width: 95% !important;
                padding: 30px 20px !important;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="login-body">
    <img src="../photo/icon.png" alt="Logo" class="logo">
    <div class="login-container">
        <h2>Admin Login</h2>
        <form action="" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>