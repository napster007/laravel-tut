<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ninja</title>
</head>
<body style="background-color: #000000;">
    <h1 style="color: #FFFFFF;">Welcome to Ninja Page</h1>
   <ul style="color: #FFFFFF;">
       <li>Name: {{ $ninja['name'] }}</li>
       <li>Age: {{ $ninja['age'] }}</li>
       <li>Skill: {{ $ninja['skill'] }}</li>
   </ul>
</body>
</html>
