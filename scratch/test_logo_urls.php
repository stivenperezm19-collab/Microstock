<?php
$urls = [
    'http://localhost:8081/microstoc/public/images/logo_microbiologia.png',
    'http://localhost:8081/microstoc/uploads/img/logo%20microbiologia.png',
    'http://localhost:8081/microstoc/uploads/img/logo_microbiologia.png',
    'http://localhost:8081/microstoc/auth/login'
];

foreach ($urls as $url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_NOBODY, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    echo "URL: $url => HTTP $httpCode\n";
}
