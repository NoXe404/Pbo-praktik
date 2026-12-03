<?php

namespace Pbo\Marketplace;

require_once('./propertyconstant.php');

use Pbo\Marketplace\produk;

class jasa {

    use produk;

    public function payment($tipe) {

    return match ($tipe) {
        "virtual" => 'virtual account',
        "qris" => 'QRIS',
        default => 'hanya bisa pembayaran va dan qris',
    };
    }

}