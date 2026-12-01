<?php
function subnet_mask(int $octet, int $block) {
    $subnet_mask = [];

    for ($i = 0; $i < 4; $i++) {
        if ($i == $octet) { // interesting octet 
            $subnet_mask[$i] = 256 - $block; // calculate interesting octet value
            continue;
        }

        if (empty($subnet_mask[$octet])) { // interesting octet value uncalculated
            $subnet_mask[$i] = 255;
            continue;
        } else { // interesting octet value calculated
            $subnet_mask[$i] = 0;
        }

    }

    return $subnet_mask[0] . "." . $subnet_mask[1] . "." . $subnet_mask[2] . "." . $subnet_mask[3] . "\n";
}