<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Verification Code</title>
</head>
<body>
    <p>Hi {{ $name }},</p>
    <p>Your verification code is:</p>
    <h2>{{ $code }}</h2>
    <p>This code is valid for 10 minutes.</p>
    <p>If you did not request this code, please ignore this email.</p>
</body>
</html>
