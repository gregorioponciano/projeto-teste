<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/home.css">
    <title>Perfil</title>
</head>
<body>
 @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
    <form action="{{ route('user.store', ['id' => $user->id])}}" method="post"> <!-- [] nesta linha tem um array -->
        @csrf
        @method('PUT')
        <label for="nome">Nome</label>
        <input type="text" name="name" value="{{ $user->name }}" id="nome"><br>
        <label for="email">Email</label>
        <input type="email" name="email" value="{{ $user->email }}" id="email"><br>
        <input type="submit" value="Atualizar">
    </form>
    <form action="{{ route('user.destroy', ['id' => $user->id]) }}" method="post">
        @csrf
        @method('DELETE')
        <input type="submit" value="Destroy">
    </form>
</body>
</html>