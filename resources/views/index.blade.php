<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Share+Tech+Mono&display=swap" rel="stylesheet">
    <title>Document</title>
</head>

<body>
    @foreach ($trains as $train)
        <h2>{{ $train['azienda'] }}</h2>
        <h3>{{ $train['giorno'] }}</h3>

    @endforeach
</body>

</html>