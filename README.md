# CIDR Subnet Calculator (PHP)

A small PHP web form that takes an IPv4 address in CIDR notation (for example `192.168.1.10/26`) and shows:

- Subnet mask
- Network address
- Broadcast address
- Hosts and subnets for that prefix

I'm building this to practice PHP and to get comfortable with subnetting by working through the math in code (the "interesting octet" and block-size method) instead of only using a calculator.

**Status: work in progress.** The core calculations are in place; edge cases and the usable host range are still being finished.

## Files

| File | What it does |
| --- | --- |
| `main.php` | Form, input handling and validation, page output |
| `subnet_mask.php` | Builds the subnet mask from the interesting octet and block size |
| `network_address.php` | Calculates the network address |
| `broadcast_address.php` | Calculates the broadcast address |
| `hosts_subnets.php` | Calculates hosts and subnets from the prefix length |

## Run it

From this folder, with PHP installed:

```
php -S localhost:8000
```

Then open `http://localhost:8000/main.php` and enter a CIDR block.

## How it works

For a prefix of `n` bits, the "interesting octet" is `n / 8` (rounded down) and the block size is `2^(8 - n % 8)`. The network address is the address with that octet rounded down to a multiple of the block size and the later octets set to 0. The broadcast address is the same octet plus `block - 1` with the later octets set to 255.

## Known issues / to do

- Validation runs after the input is split, so malformed input can show PHP warnings before the error message.
- The page shows undefined-index warnings before the first submit (the result fields read from an empty address).
- `/32` is not handled (it points past the last octet), and the host count formula gives 0 for `/31` and -1 for `/32`.
- First and last usable host (the range) is not shown yet.
- The page title is still a placeholder.
- No automated tests yet.
