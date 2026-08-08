<?php
// app/Mail/PaymentCodeMail.php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $paymentCode;
    public $paymentLink;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $paymentCode)
    {
        $this->user = $user;
        $this->paymentCode = $paymentCode;
        $this->paymentLink = route('payment.process', ['code' => $paymentCode]);
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your Payment Code - ' . config('app.name'))
                    ->view('email.payment-code')
                    ->with([
                        'userName' => $this->user->name,
                        'paymentCode' => $this->paymentCode,
                        'paymentLink' => $this->paymentLink,
                        'appName' => config('app.name'),
                    ]);
    }
}