<?php
namespace App\Traits;

trait PaymentCodeGenerator
{
    public function generatePaymentCode()
    {
        // Generate a unique payment code
        return 'PAY-' . strtoupper(uniqid()) . '-' . date('Ymd');
        
      
    }
}