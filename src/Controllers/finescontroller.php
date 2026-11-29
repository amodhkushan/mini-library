<?php

require_once __DIR__ . '/../Models/finesmodel.php';

$nic_input = '';
$result = null;

if (isset($_POST['search'])) {
    $nic_input = trim($_POST['nic'] ?? '');
    if ($nic_input !== '') {
        $fineModel = new FineModel();
        $result = $fineModel->getFinesByNIC($nic_input);
    }
}
