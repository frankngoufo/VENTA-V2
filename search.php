<?php 
require_once('db-connect.php');

$keyword = $_GET['keyword'] ?? '';

$query = $conn->query("
    SELECT * FROM invoices_tbl 
    WHERE name LIKE '%$keyword%' 
       OR tel LIKE '%$keyword%'
       OR cni LIKE '%$keyword%'
       OR invoice_code LIKE '%$keyword%'
    ORDER BY created_at DESC
");

$html = "";

while($row = $query->fetch_assoc()){
    $html .= "
        <tr>
            <td>{$row['invoice_code']}</td>
            <td>{$row['name']}</td>
            <td>{$row['tel']}</td>
            <td>{$row['cni']}</td>
            <td>{$row['typeop']}</td>
            <td>{$row['devise']}</td>
            <td>{$row['valeurchange']}</td>
            <td>{$row['tauxchange']}</td>
            <td>{$row['contrevaleurchange']}</td>
            <td>".date('d/m/Y H:i', strtotime($row['created_at']))."</td>
        </tr>
    ";
}

echo $html;
