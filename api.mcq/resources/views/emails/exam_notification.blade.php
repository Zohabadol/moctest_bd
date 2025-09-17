<!DOCTYPE html>
<html>
<head>
    <title>Exam Notification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            padding: 20px;
            text-align: center;
            color: #333;
        }
        .footer {
            text-align: center;
            padding: 10px;
            font-size: 12px;
            color: #777;
        }
        .btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Exam Notification</h2>
        </div>
        <div class="content">
            <p>Hello,</p>
            <p>We are excited to inform you about a new exam.</p>
            <p>{{ $messageContent }}</p>
            <a href="{{ url('https://mocktestbd.com/') }}" class="btn">View Exam</a>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} MockTestBD. All rights reserved.
        </div>
    </div>
</body>
</html>
