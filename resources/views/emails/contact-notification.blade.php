<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h2 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .field {
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }
        .field:last-child {
            border-bottom: none;
        }
        .field label {
            font-weight: bold;
            color: #667eea;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 5px;
        }
        .field p {
            margin: 0;
            color: #333;
        }
        .message-box {
            background-color: #f8f9fa;
            padding: 20px;
            border-left: 4px solid #667eea;
            margin-top: 10px;
            border-radius: 4px;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            background-color: #28a745;
            color: white;
            border-radius: 12px;
            font-size: 11px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📧 New Contact Message</h2>
            <div class="badge">BCMAC Church Website</div>
        </div>
        
        <div class="content">
            <p style="margin-top: 0; color: #666;">You have received a new message from your website contact form:</p>
            
            <div class="field">
                <label>👤 Full Name</label>
                <p>{{ $contact->name }}</p>
            </div>
            
            <div class="field">
                <label>📧 Email Address</label>
                <p><a href="mailto:{{ $contact->email }}" style="color: #667eea; text-decoration: none;">{{ $contact->email }}</a></p>
            </div>
            
            @if($contact->phone)
            <div class="field">
                <label>📱 Phone Number</label>
                <p>{{ $contact->phone }}</p>
            </div>
            @endif
            
            <div class="field">
                <label>💬 Message</label>
                <div class="message-box">{{ $contact->message }}</div>
            </div>
            
            <div class="field">
                <label>🕒 Received On</label>
                <p>{{ $contact->created_at->format('F d, Y - h:i A') }}</p>
            </div>
        </div>

        <div class="footer">
            <p>This email was sent from BCMAC Church website contact form.</p>
            <p style="margin-top: 10px;">© {{ date('Y') }} BCMAC Church. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
