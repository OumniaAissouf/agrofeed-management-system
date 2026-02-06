<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur interne du serveur</title>
    <style>
        /* styles pour la page d'erreur */
.error-page {
    text-align: center;
    padding: 50px;
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
    border-radius: 10px;
}

.error-title {
    font-size: 2rem;
    font-weight: bold;
}

.error-message {
    font-size: 1.2rem;
    margin-top: 20px;
}

.btn-primary {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    margin-top: 30px;
}

.btn-primary:hover {
    background-color: #0056b3;
}

    </style>
</head>
<body>
    <div class="error-page">
        <h1 class="error-title">Erreur</h1>
        <p class="error-message">{{ $message }}</p>
        <a href="{{ url('/types') }}" class="btn btn-primary">Retour à l'accueil</a>
    </div>

</body>
</html>
