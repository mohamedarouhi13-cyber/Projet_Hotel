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
    if($admin['email']){
       if(password_verify($password, $admin['password'])){
            $_SESSION['username'] = $admin['username'];
            $_SESSION['email'] = $email;
            header("location: dashboard.php");
            exit();

       }else{
        echo "<script> alert('Mot de passe incorrect !!');  
                window.location.href='login.php'</script>";
       }
    }else{
        echo "<script> alert('Email introuvable'); 
                window.location.href='login.php'</script>" ;
    }

}

?>


<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* Couleurs de ton projet Sky Hotel */
:root {
    --primary: #d4af37; /* Or luxueux */
    --bg-dark: #0a0a0a;
    --text-light: #ffffff;
    --error: #ff4d4d;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* Corps de la page avec image de fond */
.login-body {
    background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                url('../photo/sky.png'); /* Utilise une de tes images d'hôtel */
    background-size: cover;
    background-position: center;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Conteneur du formulaire (Effet verre) */
.login-container {
    background: rgba(26, 26, 26, 0.85); /* Fond sombre semi-transparent */
    backdrop-filter: blur(10px);
    padding: 40px;
    border-radius: 15px;
    border: 1px solid var(--primary); /* Bordure dorée fine */
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
    width: 100%;
    max-width: 400px;
    text-align: center;
}

.login-container h2 {
    color: var(--primary);
    font-family: 'Cinzel', serif; /* Police premium */
    margin-bottom: 30px;
    font-size: 1.8rem;
    letter-spacing: 2px;
}

/* Champs de saisie */
.login-container input {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    background: rgba(0, 0, 0, 0.5);
    border: 1px solid #333;
    border-radius: 8px;
    color: white;
    font-size: 1rem;
    outline: none;
    transition: 0.3s;
}

.login-container input:focus {
    border-color: var(--primary);
    box-shadow: 0 0 8px rgba(212, 175, 55, 0.3);
}

/* Bouton Login */
.login-container button {
    width: 100%;
    padding: 12px;
    background: var(--primary);
    color: #000;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.login-container button:hover {
    background: #b38f24;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
}

/* Animation d'entrée */
.login-container {
    animation: fadeIn 0.8s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-20px); }
    to { opacity: 1; transform: translateY(0); }
}
.logo{
position: absolute;
top: 30px;
left: 20px;
width: 120px;
}
    </style>
</head>
<body class="login-body">
<img src="../photo/icon.png" alt="Sky Hotel Logo" class="logo" width="120">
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