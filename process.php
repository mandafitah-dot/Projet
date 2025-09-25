<?php 
require_once 'model.php';
$db = new Database();
if(isset($_POST['customer']) || isset($_POST['cashier']) || isset($_POST['amount']) || isset($_POST['receive']) || isset($_POST['stat'])) {
    $customer = $_POST['customer'];
    $cashier = $_POST['cashier'];
    $amount = $_POST['amount'];
    $received = $_POST['receive'];
    $stat = $_POST['stat'];
    // creer des factures 
    if(!empty($customer) && !empty($cashier) && !empty($amount) && !empty($received) && !empty($stat)) {
        if(isset($_POST['action']) && $_POST['action'] = 'create') {
            extract($_POST);
            $returned = (int)$received - (int)$amount;
            $db->create($customer, $cashier, $amount, $received, $returned, $stat);
            
        }
        echo "<h3> Facture ajoutée </h3>" ;
        
    }
    else {
        echo "<h1> Aucune facture ajoutée </h1>" ;
    }
    
}

//Recuperer les factures
if(isset($_POST['action']) && $_POST['action'] = 'fetch') {
    $bills = $db->read();
    $output = ''; 
    if ($db->countBills() > 0) {
        $output .= '
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Caissier</th>
                        <th>Montant</th>
                        <th>Percu</th>
                        <th>Retourné</th>
                        <th>Etat</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
        ';
        foreach($bills as $bill) {
            $output .= "
                <tr>
                    <th scope=\"row\">$bill->id</th>
                    <td>$bill->customer</td>
                    <td>$bill->cashier</td>
                    <td>$bill->amount</td>
                    <td>$bill->received</td>
                    <td>$bill->returned</td>
                    <td>$bill->stat</td>
                    <td>
                        <a href=\"#\" class=\"text-info me-2 infoBtn\" title=\"Voir détails\" data-id=\"$bill->id\"><i class=\"fas fa-info-circle\"></i></a>
                        <a href=\"#\" class=\"text-primary me-2 editBtn\" title=\"Modifier\" data-id=\"$bill->id\"><i class=\"fas fa-edit\" data-toggle=\"modal\" data-target=\"#updateModal\"></i></a>
                        <a href=\"#\" class=\"text-danger me-2 deleteBtn\" title=\"Supprimer\" data-id=\"$bill->id\"><i class=\"fas fa-trash-alt\"></i></a>
                    </td>
                </tr>
            ";
        }
        $output .= "</tbody></table>";
        echo $output;
    } else {
        echo "<h3> Aucunes factures </h3>";
    }
}

//info à modifier
if(isset($_POST['workingId'])) {
    $workingId = (int)$_POST['workingId'];
    echo json_encode($db->getSingleBill($workingId));
}

//Modifier
if(isset($_POST['customerupdate']) || isset($_POST['cashierupdate']) || isset($_POST['amountupdate']) || isset($_POST['receiveupdate']) || isset($_POST['statupdate'])) {
    $customer = $_POST['customerupdate'];
    $cashier = $_POST['cashierupdate'];
    $amount = $_POST['amountupdate'];
    $received = $_POST['receiveupdate'];
    $stat = $_POST['statupdate'];
    if(isset($_POST['action']) && $_POST['action'] = 'update') {
        extract($_POST);
        $returned = (int)$received - (int)$amount;
        $db->update($id, $customer, $cashier, $amount, $received, $returned, $stat);
        echo 'perfect';
    }        
}


//info et détails sur une facture
if(isset($_POST['informationId'])) {
    $informationId = (int)$_POST['informationId'];
    echo json_encode($db->getSingleBill($informationId));
}


//SUPPRESSION
if(isset($_POST['deletionId'])) {
    $deletionId = (int)$_POST['deletionId'];
    echo $db->delete($deletionId);
}


// exportation
    if(isset($_GET['action']) && $_GET['action'] = 'export') {
        //date_default_timezone_set("Madagascar/Antananarivo");
        $ExcelFileName = "factures ". date('Y/m/d/h:i:s'). '.xls';
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename = $ExcelFileName");

        $columnName = ['Id', 'Client', 'Caissier', 'Montant', 'Percu', 'Retourné', 'Etat'];
        $data = implode("\t", Array_values($columnName)) . "\n";

        if($db->countBills() > 0) {
            $bills = $db->read();
            foreach($bills as $bill) {
                $excelData = [$bill->id, $bill->customer, $bill->cashier, $bill->amount, $bill->received, $bill->returned, $bill->stat];
                $data .= implode("\t", $excelData) . "\n";
            } 
        } else {
            $data = "Aucune factures...." ."\n" ;
        }
        echo $data;
            die();
    }
?>