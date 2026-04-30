<?php
session_start();
require "../configue.php"; 
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
   
    $sql = "SELECT * FROM reservations WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $id]); 
    $res = $stmt->fetch();
    
    if ($res) {
        
        $sqlDelete = "DELETE FROM reservations WHERE id = :id"; 
        $stmtDelete = $conn->prepare($sqlDelete); 
        if ($stmtDelete->execute([':id' => $id])) {
            echo "<script>
                    alert('Réservation annulée avec succès'); 
                    window.location.href='dashboard.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Erreur lors de la suppression'); 
                    window.location.href='dashboard.php';
                  </script>";
        }
        exit();
    } else {
        echo "<script>
                alert('Réservation introuvable'); 
                window.location.href='dashboard.php';
              </script>";
        exit();
    }
}
?>