<?php
function broadcast_address(array $ip, int $octet, int $block) {
    $ip[$octet] -= $ip[$octet] % $block; // calculate interesting octet value
    $ip[$octet] += $block - 1;

    for ($i = 3; $i > $octet; $i--) { // fill following octets
        $ip[$i] = 255;
    }

    return $ip[0] . "." . $ip[1] . "." . $ip[2] . "." . $ip[3] . "\n";
}