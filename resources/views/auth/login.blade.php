<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <menu>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            <h1>Login</h1>
            <form action="{{ route('login') }}" method="post">
                @csrf
                <label for="email">Email</label>
                <input type="email" name="email" id="email"><br>
                <label for="pass">Passoword</label>
                <input type="password" name="password" id="pass"><br>
                <input type="submit" value="Login">   
            </form>
        </menu>
    </header>
</body>
</html>