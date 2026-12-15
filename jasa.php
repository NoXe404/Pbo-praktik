
<?php

namespace Pbo\Marketplace;

require_once('./propertyconstant.php');
require_once('./payment.php');

class jasa {

    use produk;

    public function payment(paymentinterface $payment) {
        return $payment->pay();
    }

}
