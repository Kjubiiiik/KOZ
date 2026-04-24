<?php
// Cílový MD5 hash, který chceme prolomit
$targetHash = "5c4c3d6b1e6c7c0c5a5f9e3c6f4e3c0d";


$chars = "abcdefghijklmnopqrstuvwxyz"; 
$maxLength = 4; 
$maxAttempts = 1000000; 

$attempts = 0;
$startTime = microtime(true);
$found = false;
$password = "";


function bruteForce($currentPrefix, $length, $chars, &$attempts, $targetHash, &$found, &$password) {
    if ($length == 0) {
        $attempts++;
        if (md5($currentPrefix) === $targetHash) {
            $found = true;
            $password = $currentPrefix;
        }
        return;
    }

    for ($i = 0; $i < strlen($chars); $i++) {
        if ($found) return;
        bruteForce($currentPrefix . $chars[$i], $length - 1, $chars, $attempts, $targetHash, $found, $password);
    }
}


for ($l = 1; $l <= $maxLength; $l++) {
    if ($found) break;
    bruteForce("", $l, $chars, $attempts, $targetHash, $found, $password);
}

$endTime = microtime(true);
$duration = round($endTime - $startTime, 4);


echo "--- Výsledek útoku ---" . PHP_EOL;
if ($found) {
    echo "Heslo je: " . $password . PHP_EOL;
} else {
    echo "Útok nebyl úspěšný." . PHP_EOL;
}

echo "Počet pokusů: " . $attempts . PHP_EOL;
echo "Délka trvání: " . $duration . " sekund" . PHP_EOL;
?>