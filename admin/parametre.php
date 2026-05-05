<?php
session_start();
require "../configue.php";
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $ancien_pss = $_POST['ancien_pss'];
    $nv_pss = $_POST['nv_pss'];
    $vf_pss = $_POST['vf_pss'];
    
    if(empty($ancien_pss) || empty($nv_pss) || empty($vf_pss)) {
        header("Location: parametre.php");
        exit();
    } 
    $sql = ("SELECT * FROM admin WHERE email = :email");
    $stmt = $conn->prepare($sql);
    $stmt->execute([':email'=> $_SESSION['email']]);
    $admin = $stmt->fetch();

    if($admin){
        if(password_verify($ancien_pss, $admin['password'])){
            if($nv_pss == $vf_pss){
                $hash = password_hash($nv_pss, PASSWORD_DEFAULT);
                $sql = ("UPDATE admin SET password = :pass WHERE email = :email");
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':pass' => $hash,
                    ':email' => $_SESSION['email']
                    ]);
                echo"<script> 
                        alert('Mot de passe changer avec succées');
                        window.location.href='dashboard.php';
                     </script>";
                exit();
            }else{
                echo"<script> 
                        alert('Ereure de la validation de mot passe !!');
                        window.location.href='parametre.php';
                    </script>";
                exit();
            }
        }else{
            echo"<script> 
                    alert('Mot de passe incorrect !!');
                    window.location.href='parametre.php';
                </script>";   
            exit();        
        }
    }else{
        echo"<script> 
                alert('Email incorrect !!');
                window.location.href='parametre.php';
            </script>";   
        exit(); 
    }
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sky Hotel | Paramètres</title>
    <link rel="icon" type="image/png" href="../photo/icon.png">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        
        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
        }

        .settings-card {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 15px;
            border: 1px solid #333;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        .settings-card h2 {
            font-family: 'Cinzel', serif;
            color: var(--primary);
            font-size: 1.2rem;
            margin-bottom: 25px;
            border-bottom: 1px solid #333;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            background: #0a0a0a;
            border: 1px solid #333;
            border-radius: 8px;
            color: white;
            outline: none;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: var(--primary);
        }

        .btn-save {
            background: var(--primary);
            color: #000;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
            transition: var(--transition);
        }

        .btn-save:hover {
            background: #b38f24;
            transform: translateY(-2px);
        }
/* =========================================
   FORCED RESPONSIVE DESIGN (MOBILE & TABLET)
   ========================================= */

@media screen and (max-width: 992px) {
    /* 1. N-forciw l-Body iwelli Column machi Row */
    body {
        display: flex !important;
        flex-direction: column !important;
        overflow-x: hidden !important;
    }

    /* 2. L-Sidebar yweli l-foq o yakhod l-3ard kaml */
    .sidebar {
        width: 100% !important;
        height: auto !important;
        min-height: auto !important;
        position: relative !important; /* Ila kanti dayr liha fixed, hadi ghat7yedha */
        display: flex !important;
        flex-direction: column !important;
        padding: 15px !important;
        border-right: none !important;
        border-bottom: 2px solid #333 !important;
    }

    /* L-Menu yweli Horizontal o yt-scrolla */
    .sidebar nav {
        display: flex !important;
        flex-direction: row !important;
        overflow-x: auto !important;
        white-space: nowrap !important;
        gap: 15px !important;
        padding-bottom: 10px !important;
    }

    .sidebar nav a {
        margin: 0 !important; /* N7iydo margin-top li dayr l-retour */
    }

    /* 3. L-Main Content yakhod l-Blassa li bqat */
    .main-content {
        width: 100% !important;
        margin-left: 0 !important; /* Ila knti dayr margin-left 3la 9bl sidebar */
        padding: 15px !important;
        box-sizing: border-box !important;
    }

    /* 4. L-Header o User Profile */
    .header-section {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 10px !important;
    }

    .user-profile {
        margin: 0 !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }

    /* 5. Les Stats Cards ytzahmo mzyan */
    .stats-grid {
        grid-template-columns: 1fr !important; /* Kol card tched ster bo7dha */
        gap: 15px !important;
    }

    /* 6. L-Tableau (Aham 7aja bach maykhserch l'ecran) */
    .table-container {
        width: 100% !important;
        padding: 15px !important;
        box-sizing: border-box !important;
        overflow-x: auto !important; /* Scroll horizontal l-tableau */
        -webkit-overflow-scrolling: touch !important;
    }

    table {
        min-width: 700px !important; /* L-tableau yb9a chaded l-forma dyalo o tscrollih b sbe3k */
    }
}
    </style>
</head>
<body>

<aside class="sidebar">
        <div class="sidebar-header">
            <h2>Sky Admin</h2>
        </div>
        <nav>
            <a href="dashboard.php" class="nav-link">Tableau de bord</a>
            <a href="reservations.php" class="nav-link">Réservations</a>
            <a href="room.php" class="nav-link">Chambres</a>
            <a href="client.php" class="nav-link ">Bases Clients</a>
            <a href="#" class="nav-link active">Paramètres</a>
            
            <a href="../index.php" class="nav-link" style="margin-top: 50px; color: var(--primary);">Retour au site</a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="header-section">
            <h1>Configuration du Système</h1>
        </div>

        <div class="settings-grid">
            <section class="settings-card">
                <h2>Sécurité & Compte</h2>
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Ancien mot de passe</label>
                        <input type="password" name="ancien_pss" placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="nv_pss" placeholder="Entre leneauveau mot de passe">
                    </div>
                    <div class="form-group">
                        <label>Confirmer le mot de passe</label>
                        <input type="password" name="vf_pss" placeholder="Répéter le nouveau mot de passe">
                    </div>
                    <button type="submit" class="btn-save">Changer mes accès</button>
                </form>
            </section>

        </div>
    </main>

</body>
</html>