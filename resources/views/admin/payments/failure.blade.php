@extends('layouts.master')

@section('title', 'Payment Failed')

@section('css')
<style>
    .failure-container {
        max-width: 600px;
        margin: 0 auto;
        padding: 40px 20px;
        text-align: center;
    }
    
    .failure-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #dc3545 0%, #ff6b6b 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        animation: shake 0.5s ease-out;
    }
    
    .failure-icon i {
        font-size: 60px;
        color: white;
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    
    .failure-title {
        font-size: 2em;
        font-weight: 700;
        color: #dc3545;
        margin-bottom: 15px;
    }
    
    .failure-message {
        font-size: 1.1em;
        color: #666;
        margin-bottom: 30px;
        line-height: 1.6;
    }
    
    .reason-box {
        background: #fff3f3;
        border: 1px solid #ffcdd2;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 30px;
        color: #c62828;
    }
    
    .reason-box i {
        margin-right: 10px;
    }
    
    .action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .action-btn {
        padding: 15px 30px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    
    .action-btn.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .action-btn.secondary {
        background: #f8f9fa;
        color: #333;
        border: 2px solid #e0e0e0;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
    }
    
    .action-btn.primary:hover {
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .action-btn.secondary:hover {
        background: #e9ecef;
        color: #333;
    }
    
    .help-section {
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid #e0e0e0;
    }
    
    .help-section h5 {
        color: #333;
        margin-bottom: 15px;
    }
    
    .help-section p {
        color: #666;
        font-size: 0.95em;
        line-height: 1.6;
    }
    
    .help-section a {
        color: #667eea;
        text-decoration: none;
    }
    
    .help-section a:hover {
        text-decoration: underline;
    }
</style>
@endsection

@section('content')
<div class="failure-container">
    <div class="failure-icon">
        <i class="ri-close-line"></i>
    </div>
    
    <h1 class="failure-title">Payment Failed</h1>
    <p class="failure-message">
        We couldn't process your payment. Don't worry, no money has been deducted from your account.
    </p>
    
    <div class="reason-box">
        <i class="ri-information-line"></i>
        {{ $reason }}
    </div>
    
    <div class="action-buttons">
        <a href="{{ route('tickets.flights') }}" class="action-btn primary">
            <i class="ri-refresh-line"></i> Try Again
        </a>
        <a href="{{ route('root') }}" class="action-btn secondary">
            <i class="ri-home-line"></i> Go to Dashboard
        </a>
    </div>
    
    <div class="help-section">
        <h5>Need Help?</h5>
        <p>
            If you continue to experience issues with payment, please contact our support team at 
            <a href="{{ route('support.create') }}">Customer Support</a> or 
            <a href="mailto:support@airline.com">support@airline.com</a>
        </p>
    </div>
</div>
@endsection
