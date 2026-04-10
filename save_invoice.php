<?php 
session_start();
require_once('db-connect.php');

/* -----------------------------------------
   🔐 Sécurité session
------------------------------------------ */
if(!isset($_SESSION['user_id']) || !isset($_SESSION['agence'])){
    header("location: login.php");
    exit;
}

/* -----------------------------------------
   ✅ Récupération session
------------------------------------------ */
$user_id = $_SESSION['user_id'];
$agence  = $_SESSION['agence'];

/* -----------------------------------------
   1️⃣ Génération du Invoice Code
------------------------------------------ */
$yearMonth = date("Ym");
$randomNum = str_pad(rand(1, 99999), 5, "0", STR_PAD_LEFT);
$invoice_code = "FACT-$yearMonth-$randomNum";

/* -----------------------------------------
   2️⃣ Récupération des données POST
------------------------------------------ */
$name   = $_POST['name'] ?? "";
$tel    = $_POST['tel'] ?? "";
$cni    = $_POST['cni'] ?? "";
$typeop = $_POST['typeop'] ?? "";
$devise = $_POST['devise'] ?? "";

$valeur = $_POST['valeurchange'] ?? 0;
$taux   = $_POST['tauxchange'] ?? 0;
$contre = $_POST['contrevaleurchange'] ?? 0;

$datenaiss = $_POST['datenaiss'] ?? null;

/* Billetage */
$billetage = [
    "billetage_10000" => $_POST['billetage_10000'] ?? 0,
    "billetage_5000"  => $_POST['billetage_5000'] ?? 0,
    "billetage_2000"  => $_POST['billetage_2000'] ?? 0,
    "billetage_1000"  => $_POST['billetage_1000'] ?? 0,
    "billetage_500"   => $_POST['billetage_500'] ?? 0,
    "billetage_200"   => $_POST['billetage_200'] ?? 0,
    "billetage_100"   => $_POST['billetage_100'] ?? 0,
    "billetage_50"    => $_POST['billetage_50'] ?? 0,
    "billetage_20"    => $_POST['billetage_20'] ?? 0,
    "billetage_10"    => $_POST['billetage_10'] ?? 0,
    "billetage_5"     => $_POST['billetage_5'] ?? 0,
    "billetage_1"     => $_POST['billetage_1'] ?? 0
];

/* -----------------------------------------
   3️⃣ INSERTION AVEC user_id + agence
------------------------------------------ */
$insert_sql = "
    INSERT INTO invoices_tbl (
        user_id, agence,
        invoice_code, name, tel, cni, datenaiss, typeop, devise,
        valeurchange, tauxchange, contrevaleurchange,
        billetage_10000, billetage_5000, billetage_2000,
        billetage_1000, billetage_500, billetage_200,
        billetage_100, billetage_50,
        billetage_20, billetage_10, billetage_5, billetage_1
    ) VALUES (
        '$user_id', '$agence',
        '$invoice_code', '$name', '$tel', '$cni', '$datenaiss', '$typeop', '$devise',
        '$valeur', '$taux', '$contre',
        '{$billetage["billetage_10000"]}', '{$billetage["billetage_5000"]}', '{$billetage["billetage_2000"]}',
        '{$billetage["billetage_1000"]}', '{$billetage["billetage_500"]}', '{$billetage["billetage_200"]}',
        '{$billetage["billetage_100"]}', '{$billetage["billetage_50"]}',
        '{$billetage["billetage_20"]}', '{$billetage["billetage_10"]}', '{$billetage["billetage_5"]}', '{$billetage["billetage_1"]}'
    )
";

if($conn->query($insert_sql)){
    $id = $conn->insert_id;

    $_SESSION['generate_receipt_id'] = md5($id);
    $_SESSION['flashdata'] = [
        'type' => "success",
        'msg'  => "Facture enregistrée avec succès !"
    ];

} else {
    $_SESSION['flashdata'] = [
        'type' => "danger",
        'msg'  => "Erreur lors de l'enregistrement de la facture."
    ];
}

$conn->close();

header("location: ./");
exit;
?>