<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP Laravel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class=" d-flex flex-column min-vh-100">
    <header class="bg-dark text-white p-3">
        <h1>Gestion de Vues et des composants</h1>
        <nav>
            <ul>

               <li> <button class="btn btn-primary m-2"><a style="text-decoration: none" href="{{ route('home') }}" class="text-white me-3">Accueil</a></button></li>
               <li> <button class="btn btn-danger m-2"><a style="text-decoration: none" href="{{ route('products.index') }}" class="text-white me-3">Produits</a></button></li>
               <li> <button class="btn btn-secondary m-2"><a style="text-decoration: none" href="{{ route('products.create') }}" class="text-white">Ajouter un Produit</a></button></li>
               <li> <button class="btn btn-success m-2"> <a style="text-decoration: none" href="{{ route('about') }}" class="text-white me-3">A propos</a></button></li>
               <li> <button class="btn btn-secondary m-2"><a style="text-decoration: none" href="{{ route('contact') }}" class="text-white">Contact</a></button></li>
            </ul>
        </nav>
    </header>

    <main class="container my-4 flex-fill">
        @yield('content')
    </main>

    <footer class="bg-dark text-center text-light p-3">
        <p> FOOTER</p>
    </footer>
</body>
</html>
