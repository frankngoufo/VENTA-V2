<?php
session_start();
if(!isset($_SESSION['cashier']) || empty($_SESSION['cashier'])){
    header("location: login.php");
    exit;
}

require_once('db-connect.php');

$is_superadmin = !empty($_SESSION['is_superadmin']);

if($is_superadmin){
    // Super admin : voir toutes les agences et le nom de la personne qui a saisi
    $operations = $conn->query("
        SELECT invoices_tbl.*, users.name AS saisie_par
        FROM invoices_tbl
        LEFT JOIN users ON invoices_tbl.user_id = users.id
        ORDER BY invoices_tbl.created_at DESC
    ");
}else{
    // Utilisateur normal : voir seulement sa propre agence
    $user_id = $_SESSION['user_id'];
    $agence  = $_SESSION['agence'];

    $stmt = $conn->prepare("SELECT * FROM invoices_tbl WHERE user_id = ? AND agence = ? ORDER BY created_at DESC");
    $stmt->bind_param("is", $user_id, $agence);
    $stmt->execute();
    $operations = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VENTA 2</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="assets/css/style.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
<div class="container-fluid">
    <a class="navbar-brand" href="#">VENTA 2</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link active" href="./">Accueil</a></li>
            <li class="nav-item"><a class="nav-link" href="list.php">Liste des Opérations</a></li>
            <li class="nav-item"><a class="nav-link" href="javascript:void(0)" id="settingModalBtn">Settings</a></li>
        </ul>
    </div>
    <div id="user-container" class="dropdown">
        <button type="button" class="btn btn-sm btn-info text-light rounded-pill fw-bold fs-6 px-4 dropdown-toggle" data-bs-toggle="dropdown">
            <?= htmlspecialchars($_SESSION['cashier']) ?> <i class="fas fa-angle-down"></i>
        </button>
        <ul class="dropdown-menu">
            <li><a class="dropdown-item fw-bold" href="./?action=logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>
</div>
</nav>

<div class="mb-3 container mt-3">
    <input type="text" class="form-control rounded-0" id="customer" placeholder="Rechercher (nom, tel, cni, facture...)">
</div>

<hr>

<div class="container mt-4">
<h3 class="mb-4 text-center">Liste complète des opérations</h3>
<div class="table-responsive">
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Facture Numero</th>
                <th>Nom</th>
                <th>Téléphone</th>
                <th>CNI</th>
                <th>Type Opération</th>
                <th>Devise</th>
                <th>Valeur Échangée</th>
                <th>Taux</th>
                <th>Contre-valeur</th>
                <th>Date</th>
                <?php if($is_superadmin): ?>
                    <th>Saisi par</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody id="operation-list">
            <?php while($row = $operations->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['invoice_code']) ?></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['tel']) ?></td>
                <td><?= htmlspecialchars($row['cni']) ?></td>
                <td><?= htmlspecialchars($row['typeop']) ?></td>
                <td><?= htmlspecialchars($row['devise']) ?></td>
                <td><?= htmlspecialchars($row['valeurchange']) ?></td>
                <td><?= htmlspecialchars($row['tauxchange']) ?></td>
                <td><?= htmlspecialchars($row['contrevaleurchange']) ?></td>
                <td><?= date("d/m/Y H:i", strtotime($row['created_at'])) ?></td>
                <?php if($is_superadmin): ?>
                    <td><?= htmlspecialchars($row['saisie_par']) ?></td>
                <?php endif; ?>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</div>

<script>
$(document).ready(function(){
    $("#customer").on("keyup", function(){
        let keyword = $(this).val().trim();
        $.ajax({
            url: "search.php",
            type: "GET",
            data: { keyword: keyword },
            success: function(response){
                $("#operation-list").html(response);
            }
        });
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>