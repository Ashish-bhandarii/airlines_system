<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ ucfirst($gateway) }} Payment - Test Mode</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: {{ $gateway === 'khalti' ? 'linear-gradient(135deg, #5C2D91 0%, #7B3FA0 100%)' : 'linear-gradient(135deg, #60BB46 0%, #7ACC60 100%)' }};
        }
        
        .payment-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            margin: 20px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo img {
            height: 50px;
        }
        
        .logo h2 {
            color: {{ $gateway === 'khalti' ? '#5C2D91' : '#60BB46' }};
            margin-top: 10px;
        }
        
        .test-badge {
            background: #ff9800;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.75em;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .amount-display {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 25px;
        }
        
        .amount-label {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        
        .amount-value {
            font-size: 2em;
            font-weight: 700;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-group input {
            width: 100%;
            padding: 14px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: {{ $gateway === 'khalti' ? '#5C2D91' : '#60BB46' }};
        }
        
        .form-group .hint {
            font-size: 0.8em;
            color: #888;
            margin-top: 5px;
        }
        
        .btn-pay {
            width: 100%;
            padding: 16px;
            background: {{ $gateway === 'khalti' ? 'linear-gradient(135deg, #5C2D91 0%, #7B3FA0 100%)' : 'linear-gradient(135deg, #60BB46 0%, #7ACC60 100%)' }};
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .btn-pay:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .btn-pay:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-cancel {
            width: 100%;
            padding: 14px;
            background: transparent;
            color: #666;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s;
        }
        
        .btn-cancel:hover {
            background: #f5f5f5;
        }
        
        .error-message {
            background: #ffebee;
            color: #c62828;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
            font-size: 0.9em;
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
        }
        
        .step {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #e0e0e0;
        }
        
        .step.active {
            background: {{ $gateway === 'khalti' ? '#5C2D91' : '#60BB46' }};
        }
        
        .otp-section {
            display: none;
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        
        .loading .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #e0e0e0;
            border-top-color: {{ $gateway === 'khalti' ? '#5C2D91' : '#60BB46' }};
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 15px;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .credentials-hint {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.85em;
        }
        
        .credentials-hint strong {
            color: #1565c0;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="logo">
            @if($gateway === 'khalti')
                <img src="https://khalti.s3.ap-south-1.amazonaws.com/KPP/khalti-icon.png" alt="Khalti" onerror="this.style.display='none'">
                <h2>Khalti Payment</h2>
            @else
                <img src="https://esewa.com.np/common/images/esewa_logo.png" alt="eSewa" onerror="this.style.display='none'">
                <h2>eSewa Payment</h2>
            @endif
            <span class="test-badge">🧪 TEST MODE</span>
        </div>
        
        <div class="amount-display">
            <div class="amount-label">Amount to Pay</div>
            <div class="amount-value">Rs {{ number_format($amount, 2) }}</div>
        </div>
        
        <div class="credentials-hint">
            <strong>Test Credentials:</strong><br>
            @if($gateway === 'khalti')
                ID: <code>9800000000</code> | MPIN: <code>1111</code> | OTP: <code>987654</code>
            @else
                ID: <code>9806800001</code> | Password: <code>Nepal@123</code> | OTP: <code>123456</code>
            @endif
        </div>
        
        <div class="error-message" id="errorMessage"></div>
        
        <!-- Step 1: Login -->
        <div id="loginSection">
            <div class="step-indicator">
                <div class="step active"></div>
                <div class="step"></div>
            </div>
            
            <form id="loginForm">
                <div class="form-group">
                    <label>{{ $gateway === 'khalti' ? 'Khalti ID (Mobile Number)' : 'eSewa ID (Mobile Number)' }}</label>
                    <input type="tel" id="userId" placeholder="98XXXXXXXX" maxlength="10" required>
                    <div class="hint">Enter 10-digit mobile number</div>
                </div>
                
                <div class="form-group">
                    <label>{{ $gateway === 'khalti' ? 'MPIN' : 'Password' }}</label>
                    <input type="password" id="password" placeholder="{{ $gateway === 'khalti' ? '4-digit MPIN' : 'Password' }}" required>
                </div>
                
                <button type="submit" class="btn-pay">Continue</button>
                <button type="button" class="btn-cancel" onclick="cancelPayment()">Cancel Payment</button>
            </form>
        </div>
        
        <!-- Step 2: OTP -->
        <div id="otpSection" class="otp-section">
            <div class="step-indicator">
                <div class="step active"></div>
                <div class="step active"></div>
            </div>
            
            <form id="otpForm">
                <div class="form-group">
                    <label>Enter OTP</label>
                    <input type="text" id="otp" placeholder="Enter 6-digit OTP" maxlength="6" required>
                    <div class="hint">OTP sent to your mobile number</div>
                </div>
                
                <button type="submit" class="btn-pay">Pay Rs {{ number_format($amount, 2) }}</button>
                <button type="button" class="btn-cancel" onclick="goBack()">Back</button>
            </form>
        </div>
        
        <!-- Loading -->
        <div id="loadingSection" class="loading">
            <div class="spinner"></div>
            <p>Processing your payment...</p>
        </div>
    </div>
    
    <script>
        const gateway = '{{ $gateway }}';
        const successUrl = '{{ $success_url }}';
        const failureUrl = '{{ $failure_url }}';
        
        // Valid test credentials
        const validCredentials = {
            khalti: { id: '9800000000', password: '1111', otp: '987654' },
            esewa: { id: '9806800001', password: 'Nepal@123', otp: '123456' }
        };
        
        // Also accept alternate IDs
        const validIds = {
            khalti: ['9800000000', '9800000001', '9800000002', '9800000003', '9800000004', '9800000005'],
            esewa: ['9806800001', '9806800002', '9806800003', '9806800004']
        };
        
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const userId = document.getElementById('userId').value;
            const password = document.getElementById('password').value;
            
            // Validate credentials
            const isValidId = validIds[gateway].includes(userId);
            const isValidPassword = password === validCredentials[gateway].password;
            
            if (!isValidId) {
                showError('Invalid ' + (gateway === 'khalti' ? 'Khalti' : 'eSewa') + ' ID');
                return;
            }
            
            if (!isValidPassword) {
                showError('Invalid ' + (gateway === 'khalti' ? 'MPIN' : 'Password'));
                return;
            }
            
            // Show OTP section
            hideError();
            document.getElementById('loginSection').style.display = 'none';
            document.getElementById('otpSection').style.display = 'block';
        });
        
        document.getElementById('otpForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const otp = document.getElementById('otp').value;
            
            if (otp !== validCredentials[gateway].otp) {
                showError('Invalid OTP');
                return;
            }
            
            // Show loading and redirect to success
            hideError();
            document.getElementById('otpSection').style.display = 'none';
            document.getElementById('loadingSection').style.display = 'block';
            
            setTimeout(function() {
                window.location.href = successUrl;
            }, 2000);
        });
        
        function goBack() {
            document.getElementById('otpSection').style.display = 'none';
            document.getElementById('loginSection').style.display = 'block';
            document.getElementById('otp').value = '';
        }
        
        function cancelPayment() {
            // Redirect to cancel route which releases seat locks
            window.location.href = "{{ route('payment.cancel') }}";
        }
        
        function showError(message) {
            const errorEl = document.getElementById('errorMessage');
            errorEl.textContent = message;
            errorEl.style.display = 'block';
        }
        
        function hideError() {
            document.getElementById('errorMessage').style.display = 'none';
        }
    </script>
</body>
</html>
