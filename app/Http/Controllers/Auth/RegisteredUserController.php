<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use App\Mail\PaymentCodeMail;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
            'role' => 'required|in:seller,buyer,broker,admin',
            'contact_number' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
        ]);

        // Use transaction for data consistency
        $user = DB::transaction(function () use ($request) {
            // Generate unique payment code
            $paymentCode = $this->generatePaymentCode();
            
            // Create user with payment code
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'contact_number' => $request->contact_number,
                'location' => $request->location,
                'status' => 'pending',
                'payment_code' => $paymentCode,
                'payment_status' => 'pending',
            ]);

            // Send payment code email
            $this->sendPaymentCodeEmail($user, $paymentCode);

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        // Different redirect messages based on role
        $message = $this->getRegistrationMessage($user->role);
        
        return redirect()->route('login')
            ->with('success', $message)
            ->with('payment_code', $user->payment_code); // Optional: flash payment code
    }

    /**
     * Generate a unique payment code
     */
    private function generatePaymentCode(): string
    {
        // Format: PAY-{random}-{date}
        // Example: PAY-7C3B9F-20231201
        $random = strtoupper(bin2hex(random_bytes(3))); // 6 characters
        $date = date('Ymd');
        
        return "PAY-{$random}-{$date}";
        
        // Alternative: using uniqid
        // return 'PAY-' . strtoupper(uniqid()) . '-' . date('YmdHis');
    }

    /**
     * Send payment code email to user
     */
    private function sendPaymentCodeEmail(User $user, string $paymentCode): void
    {
        try {
            Mail::to($user->email)->send(new PaymentCodeMail($user, $paymentCode));
            
            // Log successful email sending
            \Log::info("Payment code email sent to {$user->email} with code: {$paymentCode}");
            
        } catch (\Exception $e) {
            // Log error but don't fail registration
            \Log::error("Failed to send payment code email to {$user->email}: " . $e->getMessage());
            
            // You might want to queue the email for retry
            // Mail::to($user->email)->queue(new PaymentCodeMail($user, $paymentCode));
        }
    }

    /**
     * Get appropriate registration message based on user role
     */
    private function getRegistrationMessage(string $role): string
    {
        $messages = [
            'seller' => 'Registration successful! Please check your email for the payment code to complete your seller verification.',
            'buyer' => 'Registration successful! Please check your email for your payment code.',
            'broker' => 'Registration successful! Please check your email for the payment code to activate your broker account.',
        ];

        return $messages[$role] ?? 'Registration successful! Please check your email for your payment code.';
    }
}