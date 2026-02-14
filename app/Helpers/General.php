<?php

// @TODO implement
function usd_to_rupiah_format($amount)
{
    $rate = 14000;
    return 'Rp ' . number_format($amount * $rate, 2, ',', '.');
}