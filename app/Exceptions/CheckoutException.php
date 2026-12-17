<?php
namespace App\Exceptions;

/** Thrown inside the checkout transaction when the cart can no longer be fulfilled. */
class CheckoutException extends \RuntimeException {}
