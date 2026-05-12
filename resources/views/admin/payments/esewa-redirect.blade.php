<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirecting to eSewa...</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #60BB46 0%, #7ACC60 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .redirect-container {
            background: white;
            padding: 50px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 90%;
        }
        
        .logo {
            width: 150px;
            margin-bottom: 30px;
        }
        
        h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.5em;
        }
        
        p {
            color: #666;
            margin-bottom: 25px;
        }
        
        .loader {
            width: 50px;
            height: 50px;
            border: 4px solid #e0e0e0;
            border-top-color: #60BB46;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
        
        .manual-btn {
            display: inline-block;
            padding: 12px 30px;
            background: #60BB46;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            font-size: 1em;
            transition: background 0.3s ease;
        }
        
        .manual-btn:hover {
            background: #50A036;
        }
        
        .note {
            margin-top: 20px;
            font-size: 0.85em;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="redirect-container">
        <img src="https://esewa.com.np/common/images/esewa_logo.png" 
             alt="eSewa" class="logo"
             onerror="this.src='https://cdn.esewa.com.np/ui/images/esewa_og.png'">
        <div class="loader"></div>
        <h2>Redirecting to eSewa</h2>
        <p>Please wait while we redirect you to eSewa payment gateway...</p>
        
        <form id="esewa-form" action="{{ $payment_url }}" method="POST" style="display: none;">
            @foreach($form_data as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
        </form>
        
        <noscript>
            <p style="color: #e74c3c;">JavaScript is disabled. Please click the button below to continue.</p>
        </noscript>
        
        <button type="button" class="manual-btn" onclick="document.getElementById('esewa-form').submit();">
            Continue to eSewa
        </button>
        
        <p class="note">If you are not redirected automatically, click the button above.</p>
    </div>
    
    <script>
        // Auto-submit the form after a short delay
        setTimeout(function() {
            document.getElementById('esewa-form').submit();
        }, 1500);
    </script>
</body>
</html>
