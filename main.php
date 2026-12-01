<?php
require_once __DIR__ . ('/broadcast_address.php');
require_once __DIR__ . ('/hosts_subnets.php');
require_once __DIR__ . ('/network_address.php');
require_once __DIR__ . ('/subnet_mask.php');

$octet = 0;
$block = 0;
$ip = [];
$bits = 0;

if (isset($_POST['cidr'])) {
    ### Sanitization ###

    $input = $_POST['cidr'];

    ### Instantiation ###

    $cidr = explode("/", $input); // split ip and prefix on forward slash => address becomes array

    $ip = explode(".", $cidr[0]); // split octets on period => ip becomes array
    $bits = $cidr[1]; // instantiate bits value

    $octet = (int) ($bits / 8); // determine affected octet
    $block = 2**(8 - $bits % 8); // determine block size

    ### Error Catching ###
    
    if (!preg_match('/^\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}\/\d{1,2}$/', $input)) { // Strict regex for CIDR
        echo "Error: Input must be in CIDR notation (i.e. X.X.X.X/X).\n";
        exit;
    }

    foreach ($ip as $byte) { 
        if ($byte > 255 || $byte < 0) { // determine if octet falls out of bounds
            echo "Error: Byte must be between 0 and 255.\n";
            exit;
        }
    }

    if ($bits > 32 || $bits < 0) { // determine if prefix falls out of bounds
        echo "Error: Prefix must be between 0 and 32.\n";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Title</title>
</head>
<body>
    <form method="POST">
        <label for="cidr">Enter a CIDR block (i.e. X.X.X.X/X): </label>
        <input type="text" id="cidr" name="cidr">
        <button type="submit">Submit</button>
        <br>
        <?php echo "IP Address:  " . $ip[0] . "." . $ip[1] . "." . $ip[2] . "." . $ip[3] . "\n"; ?>
        <br>
        <?php echo "Subnet Mask: " . subnet_mask($octet, $block); ?>
        <br>
        <?php echo "Network Address:   " . network_address($ip, $octet, $block); ?>
        <br>
        <?php echo "Broadcast Address: " . broadcast_address($ip, $octet, $block); ?>
        <br>
        <?php echo "CIDR Range: " . hosts_subnets($bits); ?>
    </form>
</body>
</html>