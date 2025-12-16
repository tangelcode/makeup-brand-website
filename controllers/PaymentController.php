<?php
// aurora-beauty/controllers/PaymentController.php

require_once '../../vendor/autoload.php';

class PaymentController {
    private $conn;
    private $esewa_secret_key;
    private $esewa_merchant_code;

    public function __construct($db) {
        $this->conn = $db;
        
        // Configuration for different payment methods
        $this->configurePaymentMethods();
    }

    private function configurePaymentMethods() {
        // Stripe Configuration (for international cards)
        \Stripe\Stripe::setApiKey('sk_test_your_secret_key_here'); // Replace with your Stripe test secret key
        
        // eSewa Configuration (Nepal)
        $this->esewa_secret_key = 'your_esewa_secret_key_here';
        $this->esewa_merchant_code = 'your_esewa_merchant_code_here';
        
        // Khalti Configuration (alternative)
        $this->khalti_secret_key = 'your_khalti_secret_key_here';
        $this->khalti_public_key = 'your_khalti_public_key_here';
    }

    public function processPayment($order_id, $payment_data) {
        $validation = $this->validatePaymentData($payment_data);
        if (!$validation['success']) {
            return $validation;
        }

        $payment_method = $payment_data['payment_method'];
        
        // Route to appropriate payment processor
        switch ($payment_method) {
            case 'cod':
                return $this->processCOD($order_id, $payment_data);
                
            case 'stripe':
                return $this->processStripe($order_id, $payment_data);
                
            case 'esewa':
                return $this->processEsewa($order_id, $payment_data);
                
            case 'khalti':
                return $this->processKhalti($order_id, $payment_data);
                
            case 'qr':
                return $this->processQRPayment($order_id, $payment_data);
                
            default:
                return ['success' => false, 'message' => 'Unsupported payment method'];
        }
    }

    // =============================
    // 1. CASH ON DELIVERY (COD)
    // =============================
    private function processCOD($order_id, $payment_data) {
        $payment = new Payment($this->conn);
        $payment->order_id = $order_id;
        $payment->payment_method = 'cod';
        $payment->amount = $payment_data['amount'];
        $payment->currency = $payment_data['currency'] ?? 'NPR';
        
        // Simulate COD success
        $payment->payment_status = 'pending'; // COD is pending until delivery
        $payment->transaction_id = 'COD_' . bin2hex(random_bytes(8));
        
        if ($payment->create()) {
            $order = new Order($this->conn);
            $order->id = $order_id;
            $order->status = 'processing';
            if ($order->updateStatus()) {
                return [
                    'success' => true,
                    'message' => 'Order placed successfully. Pay on delivery.',
                    'transaction_id' => $payment->transaction_id,
                    'payment_method' => 'cod'
                ];
            }
        }
        
        return ['success' => false, 'message' => 'Unable to process COD payment.'];
    }

    // =============================
    // 2. STRIPE (International)
    // =============================
    private function processStripe($order_id, $payment_data) {
        try {
            if (!isset($payment_data['payment_method_id'])) {
                return ['success' => false, 'message' => 'Payment method ID required for Stripe'];
            }

            $payment_intent = \Stripe\PaymentIntent::create([
                'amount' => $payment_data['amount'] * 100, // Convert to cents
                'currency' => 'npr', // Stripe supports NPR
                'payment_method' => $payment_data['payment_method_id'],
                'confirmation_method' => 'manual',
                'confirm' => true,
                'metadata' => [
                    'order_id' => $order_id,
                    'customer_email' => $payment_data['email'] ?? ''
                ]
            ]);

            if ($payment_intent->status === 'succeeded') {
                return $this->savePaymentRecord($order_id, 'stripe', $payment_data, $payment_intent->id);
            } else {
                return ['success' => false, 'message' => 'Stripe payment not confirmed: ' . $payment_intent->status];
            }
        } catch (\Stripe\Exception\ApiErrorException $e) {
            return ['success' => false, 'message' => 'Stripe error: ' . $e->getMessage()];
        }
    }

    // =============================
    // 3. ESEWA (Nepal)
    // =============================
    private function processEsewa($order_id, $payment_data) {
        // Generate unique transaction ID for eSewa
        $transaction_id = 'ESEWA_' . time() . '_' . bin2hex(random_bytes(4));
        
        // Save pending payment record
        $payment = new Payment($this->conn);
        $payment->order_id = $order_id;
        $payment->payment_method = 'esewa';
        $payment->amount = $payment_data['amount'];
        $payment->currency = 'NPR';
        $payment->payment_status = 'pending';
        $payment->transaction_id = $transaction_id;
        
        if ($payment->create()) {
            // Return eSewa payment URL for frontend redirection
            $esewa_url = $this->generateEsewaPaymentUrl($order_id, $payment_data['amount'], $transaction_id);
            
            return [
                'success' => true,
                'message' => 'Redirect to eSewa for payment',
                'redirect_url' => $esewa_url,
                'transaction_id' => $transaction_id,
                'payment_method' => 'esewa'
            ];
        }
        
        return ['success' => false, 'message' => 'Unable to initialize eSewa payment.'];
    }

    private function generateEsewaPaymentUrl($order_id, $amount, $transaction_id) {
        // eSewa payment URL structure
        $success_url = SITE_URL . '/api/payment/esewa-success.php?pid=' . $transaction_id;
        $failure_url = SITE_URL . '/api/payment/esewa-failure.php?pid=' . $transaction_id;
        
        // For testing (sandbox URL)
        $esewa_url = "https://uat.esewa.com.np/epay/main";
        
        // For production:
        // $esewa_url = "https://esewa.com.np/epay/main";
        
        // Parameters for eSewa
        $params = [
            'amt' => $amount,
            'pdc' => 0, // Product delivery charge
            'psc' => 0, // Service charge
            'txAmt' => 0, // Tax amount
            'tAmt' => $amount, // Total amount
            'pid' => $transaction_id,
            'scd' => $this->esewa_merchant_code,
            'su' => $success_url,
            'fu' => $failure_url
        ];
        
        return $esewa_url . '?' . http_build_query($params);
    }

    // =============================
    // 4. KHALTI (Nepal)
    // =============================
    private function processKhalti($order_id, $payment_data) {
        if (!isset($payment_data['khalti_token'])) {
            return ['success' => false, 'message' => 'Khalti token required'];
        }

        // Initialize Khalti payment verification
        $verification_url = "https://khalti.com/api/v2/payment/verify/";
        
        $payload = [
            'token' => $payment_data['khalti_token'],
            'amount' => $payment_data['amount'] * 100 // Khalti uses paisa
        ];

        $headers = [
            'Authorization: Key ' . $this->khalti_secret_key,
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $verification_url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpcode == 200) {
            $result = json_decode($response, true);
            
            if (isset($result['idx'])) {
                return $this->savePaymentRecord($order_id, 'khalti', $payment_data, $result['idx']);
            }
        }

        return ['success' => false, 'message' => 'Khalti payment verification failed'];
    }

    // =============================
    // 5. QR PAYMENT (ConnectIPS/Fonepay)
    // =============================
    private function processQRPayment($order_id, $payment_data) {
        // Generate QR code for payment
        $transaction_id = 'QR_' . time() . '_' . bin2hex(random_bytes(4));
        
        // Save pending payment record
        $payment = new Payment($this->conn);
        $payment->order_id = $order_id;
        $payment->payment_method = 'qr';
        $payment->amount = $payment_data['amount'];
        $payment->currency = 'NPR';
        $payment->payment_status = 'pending';
        $payment->transaction_id = $transaction_id;
        
        if ($payment->create()) {
            // Generate QR code data for ConnectIPS/Fonepay
            $qr_data = $this->generateQRData($order_id, $payment_data['amount'], $transaction_id);
            
            return [
                'success' => true,
                'message' => 'Scan QR code to complete payment',
                'qr_data' => $qr_data,
                'transaction_id' => $transaction_id,
                'payment_method' => 'qr'
            ];
        }
        
        return ['success' => false, 'message' => 'Unable to generate QR payment.'];
    }

    private function generateQRData($order_id, $amount, $transaction_id) {
        // This is a sample QR data format for ConnectIPS
        // You'll need to implement based on your bank's API
        
        $qr_data = [
            'type' => 'connectips',
            'merchant_name' => 'Aurora Beauty',
            'merchant_id' => 'your_merchant_id',
            'transaction_id' => $transaction_id,
            'amount' => $amount,
            'currency' => 'NPR',
            'timestamp' => time(),
            'callback_url' => SITE_URL . '/api/payment/qr-callback.php?tid=' . $transaction_id
        ];
        
        return json_encode($qr_data);
    }

    // =============================
    // HELPER METHODS
    // =============================
    private function savePaymentRecord($order_id, $method, $payment_data, $transaction_id) {
        $payment = new Payment($this->conn);
        $payment->order_id = $order_id;
        $payment->payment_method = $method;
        $payment->amount = $payment_data['amount'];
        $payment->currency = $payment_data['currency'] ?? 'NPR';
        $payment->payment_status = 'completed';
        $payment->transaction_id = $transaction_id;
        
        if ($payment->create()) {
            $order = new Order($this->conn);
            $order->id = $order_id;
            $order->status = 'processing';
            
            if ($order->updateStatus()) {
                return [
                    'success' => true,
                    'message' => 'Payment processed successfully via ' . ucfirst($method),
                    'transaction_id' => $transaction_id,
                    'payment_method' => $method
                ];
            }
        }
        
        return ['success' => false, 'message' => 'Unable to save payment record.'];
    }

    private function validatePaymentData($payment_data) {
        $required_fields = ['payment_method', 'amount'];
        foreach ($required_fields as $field) {
            if (!isset($payment_data[$field]) || empty($payment_data[$field])) {
                return ['success' => false, 'message' => "Missing required field: $field"];
            }
        }

        $valid_methods = ['cod', 'stripe', 'esewa', 'khalti', 'qr'];
        if (!in_array($payment_data['payment_method'], $valid_methods)) {
            return ['success' => false, 'message' => 'Invalid payment method.'];
        }

        if (!is_numeric($payment_data['amount']) || $payment_data['amount'] <= 0) {
            return ['success' => false, 'message' => 'Invalid amount.'];
        }

        return ['success' => true];
    }

    public function getPaymentDetails($order_id) {
        $payment = new Payment($this->conn);
        $payment->order_id = $order_id;

        if ($payment->readByOrder()) {
            return [
                'success' => true,
                'payment' => [
                    'id' => $payment->id,
                    'payment_method' => $payment->payment_method,
                    'payment_status' => $payment->payment_status,
                    'transaction_id' => $payment->transaction_id,
                    'amount' => $payment->amount,
                    'currency' => $payment->currency,
                    'created_at' => $payment->created_at
                ]
            ];
        }

        return ['success' => false, 'message' => 'Payment not found.'];
    }

    public function refundPayment($order_id) {
        $payment = new Payment($this->conn);
        $payment->order_id = $order_id;

        if ($payment->readByOrder()) {
            // Simulate refund
            $payment->payment_status = 'refunded';
            if ($payment->updateStatus()) {
                $order = new Order($this->conn);
                $order->id = $order_id;
                $order->status = 'refunded';
                if ($order->updateStatus()) {
                    return ['success' => true, 'message' => 'Payment refunded successfully.'];
                }
            }
        }

        return ['success' => false, 'message' => 'Unable to refund payment.'];
    }
}
?>