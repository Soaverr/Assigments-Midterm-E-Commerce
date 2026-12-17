<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Checkout Verification Code</title>
</head>
<body>
    <p>Hi {{ $name }},</p>
    <p>Your checkout verification code is:</p>
    <h2>{{ $code }}</h2>
    <p>This code is valid for 10 minutes.</p>
    <p>If you did not request this code, please ignore this message.</p>
    <p>Thank you for shopping with us.</p>
</body>
</html>
