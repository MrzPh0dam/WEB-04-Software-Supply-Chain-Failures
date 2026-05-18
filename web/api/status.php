<?php

if($_GET['token'] != 'debug-build-3821'){
    die("Access denied");
}

echo json_encode([
    "build"=>"production",
    "registry"=>"registry.acme.local",
    "release_api"=>"/api/release.php"
]);

?>
