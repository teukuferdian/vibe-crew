<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="0;url={{ route('talents.search') }}">
    <title>Vibe Crew Indonesia</title>
</head>
<body class="bg-black text-white flex items-center justify-center min-h-screen">
    <script>
        window.location.href = "{{ route('talents.search') }}";
    </script>
</body>
</html>