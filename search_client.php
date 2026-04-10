<?php
require_once('db-connect.php');

$q = $_GET['q'] ?? '';

if(!empty($q)){
    $q = $conn->real_escape_string($q);

    $sql = "SELECT DISTINCT name, tel, cni, datenaiss 
            FROM invoices_tbl 
            WHERE name LIKE '%$q%' 
            OR tel LIKE '%$q%' 
            LIMIT 10";

    $result = $conn->query($sql);

    if($result && $result->num_rows > 0){
        while($row = $result->fetch_assoc()){

            $name = addslashes($row['name']);
            $tel = addslashes($row['tel']);
            $cni = addslashes($row['cni']);
            $datenaiss = $row['datenaiss']; // format YYYY-MM-DD

            echo "<a href='#' class='list-group-item list-group-item-action'
                    onclick=\"selectClient('$name','$tel','$cni','$datenaiss')\">
                    $name - $tel
                  </a>";
        }
    } else {
        echo "<div class='list-group-item'>Aucun client trouvé</div>";
    }
}
?>