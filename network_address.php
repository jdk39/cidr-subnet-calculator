<?php
function network_address(array $ip, int $octet, int $block) {
    $ip[$octet] -= $ip[$octet] % $block; // calculate interesting octet value

    for ($i = 3; $i > $octet; $i--) { // empty following octets
        $ip[$i] = 0;
    }

    return $ip[0] . "." . $ip[1] . "." . $ip[2] . "." . $ip[3] . "\n";
}