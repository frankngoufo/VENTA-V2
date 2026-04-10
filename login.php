<?php
session_start();
$conn = new mysqli("localhost", "root", "", "invoice_db");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
if($user['is_superadmin'] == 1){
    $_SESSION['is_superadmin'] = true;
} else {
    $_SESSION['is_superadmin'] = false;
}

    if(!isset($_POST['cashier'], $_POST['password'])){
        echo "Champs manquants";
        exit;
    }

    $cashier = $_POST['cashier'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE name = ?");
    $stmt->bind_param("s", $cashier);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();

        if($password === $user['password']){ // ⚠️ idéalement utiliser password_verify()

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['cashier'] = $user['name'];
            $_SESSION['agence'] = $user['agence'];

            // 🔹 Détecter super admin
            $_SESSION['is_superadmin'] = ($user['name'] === 'JULES KAMNANG' && $user['password'] === 'JULES') ? true : false;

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
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login VENTA 2</title>
    <!-- Fontawesome CSS CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Bootstrap CSS CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Fontawesome CSS CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js" integrity="sha512-uKQ39gEGiyUJl4AI6L+ekBdGKpGw4xJ55+xyJG7YFlJokPNYegn9KwQ3P8A7aFQAUtUsAQHep+d/lrGqrbPIDQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- jQuery CSS CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- Bootstrap CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


</head>
<script>
$(document).ready(function(){

    // afficher le champ password quand on choisit un user
    $('#cashier').change(function(){
        $('#passwordField').removeClass('d-none');
    });

    // login AJAX
    $('#loginBtn').click(function(){

        let cashier = $('#cashier').val();
        let password = $('#password').val();

        if(!cashier || !password){
            $('#errorMsg').text("Veuillez remplir tous les champs");
            return;
        }

        $.ajax({
            url: 'login_process.php',
            type: 'POST',
            data: {
                cashier: cashier,
                password: password
            },
            success: function(response){
                if(response === "success"){
                    window.location.href = "index.php";
                }else{
                    $('#errorMsg').text(response);
                }
            }
        });
    });

});
</script>
<body class="login-page">
  <!--  <div class="page-title"><strong>GOLDEN STEP SARL VENTA 2 - Login</strong></div>  -->
    <div class="text-end fw-bolder">
    <img src="assets/img/finex.png" style="max-width: 400px; height: auto;">
  </div>
    <div class="col-lg-4 col-md-8 col-sm-12 col-12 my-3">
        <div class="card shadow w-100">
            <div class="card-body">
                <div class="container-fluid">
                    <form action="login_process.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label" for="cashier">Please Select a User:</label>
                            <select name="cashier" id="cashier" class="form-select" required="required">
                                <option value="cashier" disabled selected> -- Select User --</option>
                                <option value="BENGA NATACHA">BENGA NATACHA</option>
                                <option value="JULES KAMNANG">JULES KAMNANG</option>
                                <option value="NGOUFO FRANK">NGOUFO FRANK</option>
                                <option value="YANNICK NANTCHOUANG">YANNICK NANTCHOUANG</option>
                                <option value="MICROFINANCE">MICROFINANCE</option>
                            </select>
                        </div>
                        <div class="mb-3 d-none" id="passwordField">
    <label class="form-label">Mot de passe</label>
    <input type="password" name="password" id="password" class="form-control">
</div>

<div class="text-danger mb-2" id="errorMsg"></div>
                        <div class="mb-3 w-100 d-flex justify-content-center">
                            <button class="btn btn-primary rounded-pill"><i class="fas fa-sign-in-alt"></i> Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>