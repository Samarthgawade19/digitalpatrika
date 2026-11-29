<?php

namespace App\Payments;

use RuntimeException;

/** Raised when a payment cannot be trusted (bad signature, amount mismatch, not captured…). */
class PaymentVerificationException extends RuntimeException {}
