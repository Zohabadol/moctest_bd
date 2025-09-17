<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You for Contacting Us</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
        .header {
            text-align: center;
            background-color: #007BFF;
            color: #fff;
            padding: 15px 0;
            border-radius: 8px 8px 0 0;
        }
        .header h1 {
            margin: 0;
        }
        .content {
            padding: 20px;
            text-align: left;
        }
        .content p {
            font-size: 16px;
            line-height: 1.5;
        }
        .client-message {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            margin-top: 20px;
        }
        .client-message p {
            margin: 0;
            font-style: italic;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-top: 30px;
        }
        .footer a {
            color: #007BFF;
            text-decoration: none;
        }
        .cta-button {
            display: inline-block;
            background-color: #28a745;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 18px;
            margin-top: 20px;
            text-align: center;
        }
        .cta-button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Thank You for Reaching Out!</h1>
        </div>
        <div class="content">
            <p>Dear {{ $clientName }},</p>
            <p>Thank you for contacting us! We’ve received your message and our team is currently reviewing it. We aim to respond as quickly as possible, but please feel free to reach out if you have any urgent concerns.</p>
            
            <p>Here’s the message you sent:</p>
            <div class="client-message">
                <p><strong>Message:</strong> {{ $clientMessage }}</p>
            </div>
            
            <p>We’ll get back to you as soon as possible. In the meantime, feel free to explore more about us:</p>
            
            <a href="{{ url('/') }}" class="cta-button">Visit Our Website</a>
        </div>
        <div class="footer">
            <p>Best regards, <br> The [Your Website Name] Team</p>
            <p><a href="{{ url('/privacy-policy') }}">Privacy Policy</a> | <a href="{{ url('/unsubscribe') }}">Unsubscribe</a></p>
        </div>
    </div>

</body>
</html>
