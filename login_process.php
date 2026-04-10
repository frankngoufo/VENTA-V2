<?php
session_start();
$conn = new mysqli("localhost", "root", "", "invoice_db");

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    if(!isset($_POST['cashier'], $_POST['password'])){
        echo "Champs manquants";
        exit;
    }

    $cashier = $_POST['cashier'];
    $password = $_POST['password'];

    // 🔹 Récupération de l'utilisateur
    $stmt = $conn->prepare("SELECT * FROM users WHERE name = ?");
    $stmt->bind_param("s", $cashier);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if($password === $user['password']){ // ⚠️ idéalement password_verify()
            // ✅ Stockage en session
            $_SESSION['user_id']      = $user['id'];
            $_SESSION['cashier']      = $user['name'];
            $_SESSION['agence']       = $user['agence'];
            $_SESSION['is_superadmin']= ($user['is_superadmin'] == 1); // 🔹 Super admin

            // 🔹 Redirection
            header("Location: index.php");
            exit;

        }else{
            echo "Mot de passe incorrect";
        }

    }else{
        echo "Utilisateur introuvable";
    }
}
?>