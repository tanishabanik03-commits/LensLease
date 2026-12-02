<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Razorpay\Api\Api;

// Razorpay Test API Keys
$keyId = "rzp_test_TeyTSswVVmCH9Y";
$keySecret = "co01Fen47cWUv1SqPDup266L";

// Connect to Razorpay
$api = new Api($keyId, $keySecret);

?>
