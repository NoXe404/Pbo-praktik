
<?php

namespace Pbo\Marketplace;

require_once('./payment.php');

class qris implements paymentinterface {

    public function pay() {
        return "pembayaran menggunakan QRIS berhasil";
    }

}
