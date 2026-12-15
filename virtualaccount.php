
<?php

namespace Pbo\Marketplace;

require_once('./payment.php');

class virtualaccount implements paymentinterface {

    public function pay() {
        return "pembayaran menggunakan Virtual Account berhasil";
    }

}
