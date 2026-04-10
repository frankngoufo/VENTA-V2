<?php 
session_start();
require_once('db-connect.php');
$id = $_SESSION['generate_receipt_id'] ?? "";

// Récupérer les paramètres de la facture
$invoice_settings_qry = $conn->query("SELECT * FROM `settings_tbl`")->fetch_all(MYSQLI_ASSOC);
$invoice_settings = array_column($invoice_settings_qry, 'meta_value', 'meta_field');

// Récupérer les données de la facture
$invoice_data = $conn->query("SELECT * FROM `invoices_tbl` WHERE md5(`id`) = '{$id}'")->fetch_array();

// Définir le billetage
$billetages = [
    10000 => intval($invoice_data['billetage_10000'] ?? 0),
    5000  => intval($invoice_data['billetage_5000'] ?? 0),
    2000  => intval($invoice_data['billetage_2000'] ?? 0),
    1000  => intval($invoice_data['billetage_1000'] ?? 0),
    500   => intval($invoice_data['billetage_500'] ?? 0),
    200   => intval($invoice_data['billetage_200'] ?? 0),
    100   => intval($invoice_data['billetage_100'] ?? 0),
    50    => intval($invoice_data['billetage_50'] ?? 0),
    20    => intval($invoice_data['billetage_20'] ?? 0),
    10    => intval($invoice_data['billetage_10'] ?? 0),
    5     => intval($invoice_data['billetage_5'] ?? 0),
    1     => intval($invoice_data['billetage_1'] ?? 0),
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>FACTURE DE CHANGE</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

<style>
body {
    width: 210mm;   /* A5 paysage largeur */
    height: 148mm;  /* A5 paysage hauteur */
    margin: 0 auto;
    font-size: 13px;
    font-family: "Times New Roman", Times, serif;
}
hr.dashed {
    border-top: 1px dashed #000;
    margin: 2mm 0;
}
.container-flex {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
}
.info-client, .billetage {
    width: 48%;
}
.info-client h3 {
    margin-bottom: 8px;
    font-size: 16px;
}
.info-row {
    display: flex;
    gap: 15px;          /* espace entre label et valeur */
    margin-bottom: 8px; /* espace entre chaque ligne d'info */
    align-items: center; /* aligne verticalement label et valeur */
}
.info-label {
    font-weight: bold;
    min-width: 140px;   /* largeur fixe plus grande pour espacer du texte */
    font-size: 14px;    /* taille des labels */
}
.info-value {
    text-align: left;
    font-size: 14px;    /* taille des valeurs */
}
.billetage {
    margin-top: 5mm;
}
.table th:first-child, .table td:first-child {
    width: 5%;  /* réduit la largeur de la colonne coupures */
    text-align: left;
    font-size: 11px;
}
.table th:last-child, .table td:last-child {
    width: 5%;  /* colonne quantité prend le reste */
    text-align: center;
    font-size: 11px;
}
</style>
</head>
<body class="printable-receipt">

<div class="px-3 py-2">
    <hr class="dashed">

    <div class="text-end fw-bolder">
        <!-- <img src="assets/img/logo.png" style="max-width: 120px; height: auto;"> -->
    </div>

    <div class="header-invoice my-2">
        <div class="header-text" style="display: flex; align-items: center; justify-content: center; gap: 10px;">
            <!-- Logo -->
            
            <!-- Texte -->
            <div>
                <h4 class="fw-bolder mb-1"><?= $invoice_settings['store_name'] ?></h4>
                <h6 class="fw-bolder mb-0">
                    <small class="gold-bg"><?= $invoice_settings['store_address'] ?></small>
                </h6>
                <h6 class="fw-bolder mb-0">
                    <small class="gold-bg"><?= $invoice_settings['store_contact'] ?></small>
                </h6>
            </div>
        </div>
    </div>

    <hr class="dashed">

    <div class="container-flex">

        <!-- Colonne gauche : infos client + date + signatures -->
        <div class="info-client">
            <p></p><p></p>
            <center><h3 class="fw-bold">FACTURE CHANGE</h3></center>
<p></p><p></p><p></p><p></p>
            <div class="info-row">
                <span class="info-label">Facture N° :</span>
                <span class="info-value"><?= $invoice_data['invoice_code'] ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Client :</span>
                <span class="info-value"><?= $invoice_data['name'] ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Contact :</span>
                <span class="info-value"><?= $invoice_data['tel'] ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">N° CNI / Passeport :</span>
                <span class="info-value"><?= $invoice_data['cni'] ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Opération :</span>
                <span class="info-value"><?= $invoice_data['typeop'] ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Devise :</span>
                <span class="info-value"><?= $invoice_data['devise'] ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Valeur de change :</span>
                <span class="info-value"><?= $invoice_data['valeurchange'] ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Taux de change :</span>
                <span class="info-value"><?= $invoice_data['tauxchange'] ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Contre-Valeur :</span>
                <span class="info-value"><?= $invoice_data['contrevaleurchange'] ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Fait le :</span>
                <span class="info-value"><?= date("Y-m-d h:i A") ?></span>
            </div>
<p></p><p></p><p></p><p></p><p></p><p></p><p></p>
            <!-- Signatures juste en dessous -->
            <div style="display:flex; justify-content:space-between; margin-top:10px;">
                <div style="text-align:center;">
                    <small><b>VISA CLIENT:</b></small><br>
                    
                </div>
                <div style="text-align:center;">
                    <small><b>VISA GUICHET:</b></small><br>
                    
                </div>
            </div>
        </div>

        <!-- Colonne droite : tableau billetage -->
        <div class="billetage">
            <h6 class="fw-bold text-center">Billetage</h6>
            <table class="table table-bordered table-sm">
                <thead>
                   <tr>
                        <th>Coupures</th>
                        <th>Quantité</th>
                    </tr> 
                </thead>
                <tbody>
                    <?php 
                    $totalBilletage = 0;
                    foreach($billetages as $coupure => $qty):
                        $total = $coupure * $qty;
                        $totalBilletage += $total;
                    ?>
                    <tr>
                        <td>Coupure de <?= number_format($coupure,0,',',' ') ?> </td>
                        <td><?= $qty ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total</th>
                        <th><?= number_format($totalBilletage,0,',',' ') ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>
</div>

<script>
setTimeout(function(){
    window.print();
}, 300);
</script>

</body>
</html>

<?php
$conn->close();
unset($_SESSION['generate_receipt_id']);
?>