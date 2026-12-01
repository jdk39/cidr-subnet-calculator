<?php
function hosts_subnets(int $bits) {
    $hosts = 2**(32 - $bits) - 2; // 2 to the power of bits subtracted from 32, subtracted by 2
    $subnets = 2**$bits; // 2 to the power of bits

    return $hosts . " Hosts, " . $subnets . " Subnets";
}