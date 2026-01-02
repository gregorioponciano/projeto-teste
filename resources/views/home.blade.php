<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/home.css">
    <title>Home</title>
</head>
<body>
    <header class="header">
        <h1>Home</h1>
        <p>{{ $user->name }}</p>
        <a href="{{ route('logout') }}">Sair</a>
    </header>
    <a href="{{ route('profile.show') }}">My Profile</a>
    @foreach ($allUsers as $user )
    <h1>{{$user->name}}</h1>
    <h1>{{$user->email}}</h1>
    <h1>{{$user->password}}</h1>
        
    @endforeach
</body>
</html>