<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ninja</title>

    @vite('resources/css/app.css')
</head>
<body >
    <header>
        <nav>
            <h1 >Ninja Management</h1>
            <a href="/ninjas/create" >Create Ninja</a>
            <a href="/ninjas" >View Ninjas</a>
        </nav>
    </header>

    <main class="container">
        {{ $slot }}
    </main>
</body>
</html>
