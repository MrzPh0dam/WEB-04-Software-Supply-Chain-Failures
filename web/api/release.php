<?php

$expected = hash_hmac(
    "sha256",
    "release-admin",
    "npm_acme_internal_TOKEN_93821"
);

if(!isset($_GET['sig'])){
    die("Missing signature");
}

if($_GET['sig'] !== $expected){
    die("Invalid signature");
}

echo json_encode([
    "release_dashboard"=>"/internal/release-dashboard.php"
]);

?>
