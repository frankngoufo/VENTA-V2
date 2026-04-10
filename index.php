<?php 
session_start();
if(!isset($_SESSION['agence'])){
    header("location: login.php");
    exit;
}
$action = $_GET['action'] ?? "";
require_once('db-connect.php');
switch($action){
    case 'logout':
        session_destroy();
        header("location: login.php");
        break;
    case 'update_settings':
        $insert_batch_values = "";
        $error = "";
        try{
            foreach($_POST as $field => $value){
                if(!is_numeric($value))
                    $value = addslashes(htmlspecialchars($value));
                $check_field = $conn->query("SELECT * FROM `settings_tbl` where meta_field = '{$field}'");
                if($check_field->num_rows > 0){
                    $result = $check_field->fetch_array();
                    $id = $result['id'];
                    $update = $conn->query("UPDATE `settings_tbl` set `meta_value` = '{$value}' where `id` = {$id}");
                }else{
                    if(!empty($insert_batch_values)) $insert_batch_values .= ", ";
                    $insert_batch_values .= "('{$field}', '{$value}')";
                }
            }
            if(!empty($insert_batch_values)){
                $insert_batch_stmt = "INSERT INTO `settings_tbl` (`meta_field`, `meta_value`) VALUES {$insert_batch_values}";
                $insert_batch_qry = $conn->query($insert_batch_stmt);
            }
        }catch(Exception $e){
            $error = $e->getMessage();
        }
        if(empty($error)){
            $_SESSION['flashdata'] = [
                "type" => 'success',
                "msg" => 'Invoice Data Settings has been updated successfully'
            ];
        }else{
            $_SESSION['flashdata'] = [
                "type" => 'danger',
                "msg" => $error
            ];
        }
        header("location: ./");
        exit;
        break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VENTA 2</title>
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

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-dark" data-bs-theme="dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="./">VENTA 2 </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="./">Acceuil</a>
                </li>

                  <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="list.php">Liste des Operations</a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="javascript:void(0)" id="settingModalBtn">Settings</a>
                </li>
            </ul>
        </div>
        <div id="user-container" class="dropdown">
            <button  type="button" class="dropdow-toggle btn btn-sm btn-info text-light rounded-pill fw-bold fs-6 px-4"  data-bs-toggle="dropdown" aria-expanded="false"><?= $_SESSION['cashier'] ?? "Not Logged In" ?> <i class="fas fa-angle-down"></i></button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item fw-bold" href="./?action=logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
    </div>
    </nav>
    <div class="container-md py-3">
        <?php if(isset($_SESSION['flashdata']) && !empty($_SESSION['flashdata'])): ?>
            <div class="flashdata flashdata-<?= $_SESSION['flashdata']['type'] ?? 'default' ?> mb-3">
                <div class="d-flex w-100 align-items-center flex-wrap">
                    <div class="col-11"><?= $_SESSION['flashdata']['msg'] ?? '' ?></div>
                    <div class="col-1 text-center">
                        <a href="javascript:void(0)" onclick="this.closest('.flashdata').remove()" class="flashdata-close"><i class="far fa-times-circle"></i></a>
                    </div>
                </div>
            </div>
        <?php unset($_SESSION['flashdata']); ?>
        <?php endif; ?>
        <form action="save_invoice.php" id="order-form" method="POST">
            <input type="hidden" name="cashier" value="<?= $_SESSION['cashier'] ?? "" ?>">
            <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?? "" ?>">
            <input type="hidden" name="agence" value="<?= $_SESSION['agence'] ?? "" ?>">
            <input type="hidden" name="total_amount" value="0">
            <input type="hidden" name="discount_amount" value="0">
        <div class="row">
            <div class="col-lg-4 col-md-5 col-sm-12 col-12">
                <div class="card shadow">
                    <div class="card-header rounded-0">
                        <div class="card-title">Formulaire de change</div>
                    </div>
                    <div class="card-body rounded-0">
                        <div class="container-fluid">
                           <div class="mb-3">
    <label for="invoice_code" class="form-label">Numéro de Facture</label>
    <input type="text" class="form-control rounded-0" name="invoice_code" id="invoice_code" readonly>
</div>

<script>
    function genererNumeroFacture() {
        const date = new Date();
        const annee = date.getFullYear().toString().slice(-2); // 2 derniers chiffres de l'année
        const mois = String(date.getMonth() + 1).padStart(2, '0'); // mois sur 2 chiffres
        const jour = String(date.getDate()).padStart(2, '0'); // jour sur 2 chiffres
        const random = Math.floor(1000 + Math.random() * 9000); // nombre aléatoire à 4 chiffres
        return `FAC-${annee}${mois}${jour}-${random}`;
    }

    // Remplir automatiquement le champ au chargement de la page
    document.getElementById('invoice_code').value = genererNumeroFacture();
</script>

                           <div class="mb-3 position-relative">
    <label class="form-label">Nom ou téléphone Client</label>
    <input type="text" class="form-control rounded-0" id="searchClient" placeholder="Tapez nom ou téléphone..." autocomplete="off">

    <div id="resultList" class="list-group position-absolute w-100"></div>
</div>

<div class="mb-3">
    <label class="form-label">Nom du Client</label>
    <input type="text" class="form-control rounded-0" name="name" id="customer_name" required>
</div>

<div class="mb-3">
    <label class="form-label">Numéro de téléphone</label>
    <input type="text" class="form-control rounded-0" name="tel" id="customer_tel" required>
</div>

<div class="mb-3">
    <label class="form-label">CNI ou PASSEPORT</label>
    <input type="text" class="form-control rounded-0" name="cni" id="customer_cni" required>
</div>

<div class="mb-3">
    <label class="form-label">Date de naissance</label>
    <input type="date" class="form-control rounded-0" name="datenaiss" id="customer_datenaiss" required>
</div>
                            <div class="mb-3">
                                <label class="form-label" for="cashier">Type d'Operation:</label>
                            <select name="typeop" id="cashier" class="form-select" required="required">
                                <option devise disabled selected> </option>
                                <option value="ACHAT"> ACHAT</option>
                                 <option value="VENTE"> VENTE</option>
                            </select>
                            </div>
                             <div class="mb-3">
                                <label class="form-label" for="cashier">DEVISE:</label>
                             <select name="devise" id="cashier" class="form-select" required="required">
                                <option value="" disabled selected> </option>
                                <option value="EURO"> EURO</option>
                                <option value="DOLLAR USD"> DOLLAR USD</option>
                                <option value="DOLLAR CAD"> DOLLAR CAD</option>
                                <option value="POUNDS"> POUNDS</option>
                                <option value="FRANC SUISSE"> FRANC SUISSE</option>
                                <option value="XOF"> XOF</option>
                             </select>
                            </div>
                             <div class="mb-3">
    <label for="valeur" class="form-label">Valeur de change</label>
    <input type="number" name="valeurchange" class="form-control rounded-0" id="valeur" required>
</div>

<div class="mb-3">
    <label for="taux" class="form-label">Taux de change</label>
    <input type="number" name="tauxchange" class="form-control rounded-0" id="taux" required>
</div>

<div class="mb-3">
    <label for="contrevaleur" class="form-label">Contre valeur</label>
    <input type="number" name="contrevaleurchange" class="form-control rounded-0" id="contrevaleur" readonly>
</div>


<div class="mb-3">
    <label for="totalBilletage" class="form-label">Total billetage</label>
    <input type="number" class="form-control rounded-0" id="totalBilletage" readonly>
</div>
                            <hr>

                          
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-md-7 col-sm-12 col-12">
                <div class="card shadow">
                    <div class="card-header rounded-0">
                        <div class="card-title">Billetage</div>
                    </div>
                    <div class="card-body rounded-0">
                        <div class="container-fluid">
                            
<h5>Billetage manuel</h5>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Devise</th>
            <th>Nombre de billets / pièces</th>
        </tr>
    </thead>
    <tbody id="tableauBilletage">
        <!-- Les lignes seront générées par JS -->
    </tbody>
    
<p id="messageErreur" style="color:red; font-weight:bold;"></p>

<script>
    const valeur = document.getElementById('valeur');
    const taux = document.getElementById('taux');
    const contrevaleur = document.getElementById('contrevaleur');
    const tableau = document.getElementById('tableauBilletage');
    const totalBilletageInput = document.getElementById('totalBilletage');
    const messageErreur = document.getElementById('messageErreur');

   const coupures = [10000, 5000, 2000, 1000, 500, 200, 100, 50, 20, 10, 5,1];

// Générer les lignes du tableau
coupures.forEach(coupure => {
    const tr = document.createElement('tr');

    const tdDevise = document.createElement('td');
    tdDevise.textContent = coupure;
    tr.appendChild(tdDevise);

    const tdNombre = document.createElement('td');
    const inputNombre = document.createElement('input');
    inputNombre.type = 'number';
    inputNombre.min = 0;
    inputNombre.className = 'form-control billetage-input';
    inputNombre.name = `billetage_${coupure}`; // <-- important pour sauvegarder en base
    tdNombre.appendChild(inputNombre);
    tr.appendChild(tdNombre);

    tableau.appendChild(tr);
});


    const inputsBilletage = tableau.querySelectorAll('.billetage-input');

    // Calculer la contre-valeur automatiquement
    function calculerContreValeur() {
        const montant = parseFloat(valeur.value);
        const tauxChange = parseFloat(taux.value);
        if (!isNaN(montant) && !isNaN(tauxChange)) {
            contrevaleur.value = (montant * tauxChange).toFixed(2);
        } else {
            contrevaleur.value = '';
        }
        verifierBilletage();
    }

   const submitBtn = document.getElementById('submitBtn');
const form = document.getElementById('order-form');

// Vérifier que le total du billetage correspond à la valeur de change

form.addEventListener('submit', function(e){
    const valeurChange = parseFloat(valeur.value) || 0;
    const totalBilletage = parseFloat(totalBilletageInput.value) || 0;

    if(totalBilletage !== valeurChange){
        e.preventDefault(); // 🔥 bloque vraiment
        messageErreur.textContent = "Erreur : le total du billetage ne correspond pas à la valeur de change.";
    }
});

function verifierBilletage() {
    const valeurChange = parseFloat(valeur.value) || 0;
    let totalBilletage = 0;

    inputsBilletage.forEach((input, index) => {
        const nbBillets = parseInt(input.value) || 0;
        totalBilletage += nbBillets * coupures[index];
    });

    totalBilletageInput.value = totalBilletage;

    if (valeurChange === 0) {
        messageErreur.textContent = 'Veuillez entrer la valeur de change.';
        submitBtn.disabled = true;
    } 
    else if (totalBilletage === valeurChange) {
        messageErreur.textContent = '';
        submitBtn.disabled = false; // ✅ autorise
    } 
    else {
        messageErreur.textContent = 'Erreur : le total du billetage ne correspond pas à la valeur de change.';
        submitBtn.disabled = true; // ❌ bloque
    }
}

    // Événements pour recalculer à chaque saisie
    valeur.addEventListener('input', () => {
        calculerContreValeur();
        verifierBilletage();
    });
    taux.addEventListener('input', calculerContreValeur);
    inputsBilletage.forEach(input => input.addEventListener('input', verifierBilletage));
</script>

</table>
                            
                            <div class="d-flex justify-content-center w-100 my-3">
<button class="btn btm-sm rounded btn-primary" type="submit" id="submitBtn">
    <i class="fas fa-file-invoice"></i> Enregistrer & Imprimer le reçu
</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
    <?php include_once('settings-modal.php'); ?>
    
    <script src="assets/js/script.js"></script>
    <?php 
    if(isset($conn)){
        $conn->close();
    }
    ?>
    <?php if(isset($_SESSION['generate_receipt_id'])): ?>
    <script>
        setTimeout(function(){
            window.open("printable-receipt.php", "_blank", "width=794px,height=559px")
        },300)
    </script>
    <?php endif; ?>
    <style>
#resultList{
    z-index: 9999;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function(){

    const input = document.getElementById("searchClient");
    const resultList = document.getElementById("resultList");

    input.addEventListener("keyup", function(){
        let query = this.value;

        if(query.length < 2){
            resultList.innerHTML = "";
            return;
        }

        fetch("search_client.php?q=" + query)
        .then(res => res.text())
        .then(data => {
            resultList.innerHTML = data;
        });
    });

});

// fonction globale pour remplir les champs
function selectClient(name, tel, cni, datenaiss){
    document.getElementById("customer_name").value = name;
    document.getElementById("customer_tel").value = tel;
    document.getElementById("customer_cni").value = cni;
    document.getElementById("customer_datenaiss").value = datenaiss;

    document.getElementById("searchClient").value = name + " - " + tel;

    document.getElementById("resultList").innerHTML = "";
}
</script>
</body>
</html>