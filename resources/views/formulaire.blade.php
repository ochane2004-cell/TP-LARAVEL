<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Document</title>
</head>
<body>
    <div class="container w-50 mt-5">
    <h2 class="text-center">Ajouter un Étudiant</h2>


    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('Formulaire.store') }}" method="POST">
        @csrf


        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom') }}">
            @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
        </div>


        <div class="form-group">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}">
            @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
        </div>


        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
        </div>


        <div class="form-group">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control">
            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
        </div>


        <div class="form-group">
            <label>Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>


        <div class="form-group">
            <label>Type de Bac</label><br>
            <input type="radio" name="bac" value="marocain"> Marocain
            <input type="radio" name="bac" value="international"> International
            @error('bac') <span class="text-danger">{{ $message }}</span> @enderror
        </div>


        <div class="form-group">
            <label>Filière</label>
            <select name="filiere" class="form-control">
                <option value="-1">-- Choisir --</option>
                <option value="SMI">SMI</option>
                <option value="SMA">SMA</option>
                <option value="SEG">SEG</option>
                <option value="PC">PC</option>
            </select>
            @error('filiere') <span class="text-danger">{{ $message }}</span> @enderror
        </div>
        <div class="mt-3">
            <button type="submit" class="btn btn-outline-primary w-100">Ajouter</button>
        </div>
    </form>
</div>

    </div>

</body>
</html>
