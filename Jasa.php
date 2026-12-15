<?php

namespace Pbo\Marketplace;

require_once('./Produk.php');
require_once('./Payment.php');

use Pbo\Marketplace\Payment;

class Jasa extends Produk {

    public function payment(Payment $payment) {

        return $payment->pay();
    }
}