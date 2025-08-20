<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Napster Kun</title>
     @vite('resources/css/app.css')
</head>
<body class="text-center px-8 py-12">
    <h1 >Welcome to Napster Kun</h1>

    <ul>
        <li><a href="{{ url('/ninjas') }}" class="btn mt-4 inline-block">Go to Ninja Page</a></li>
    </ul>
</body>
</html>
