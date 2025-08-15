<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="refresh" content="3;url={{ $previous }}">
    <title>Page Not Found</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 10%; }
        h1 { color: #e74c3c; }
    </style>
    <script>
        let seconds = 3;
        function countdown() {
            if (seconds > 0) {
                document.getElementById('countdown').innerText = seconds;
                seconds--;
                setTimeout(countdown, 1000);
            } else {
                window.location.href = "{{ $previous }}";
            }
        }
        window.onload = countdown;
    </script>
</head>
<body>
    <h1>404 - Page Not Found</h1>
    <p>You will be redirected to previous page...</p>
    <p><a href="{{ $previous }}">Click here</a> if nothing happen.</p>
</body>
</html>
