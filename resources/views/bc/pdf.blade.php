<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blocages</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }
        h1 {
            text-align: center;
            margin-top: 20px;
            font-size: 24px;
            color: #333;
        }
        .content {
            margin-top: 30px;
            padding: 0 20px;
            font-size: 14px;
        }
        .blocage-info {
            margin-bottom: 20px;
        }
        .blocage-info p {
            margin: 8px 0;
        }
        footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border-top: 2px solid #ddd;
        }
        .footer-content {
            margin: 0;
        }
    </style>
</head>
<body>

    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Blocages PDF</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
            }
            h1 {
                text-align: center;
                margin-top: 20px;
            }
            .content {
                margin-top: 30px;
                padding: 0 20px;
                font-size: 14px;
            }
            .blocage-info {
                margin-bottom: 20px;
            }
            .blocage-info p {
                margin: 8px 0;
            }
        </style>
    </head>
    <body>
        <h1>Liste des Blocages - ID: {{ $blocages->ID }}</h1>

        <div class="content">
            <div class="blocage-info">
                <p><strong>ID:</strong> {{ $blocages->ID }}</p>
                <p><strong>BC:</strong> {{ $blocages->BC }}</p>
                <p><strong>Client:</strong> {{ $blocages->client }}</p>
                <p><strong>Représentant:</strong> {{ $blocages->rep }}</p>
                <p><strong>Date:</strong> {{ $blocages->DATES }}</p>
                <p><strong>Plafond:</strong> {{ $blocages->Plafond }}</p>
                <p><strong>Solde:</strong> {{ $blocages->solde }}</p>
                <p><strong>Portefeuille:</strong> {{ $blocages->portefeuille }}</p>
                <p><strong>Encours:</strong> {{ $blocages->encours }}</p>
                <p><strong>Montant Bloqué:</strong> {{ $blocages->mbc }}</p>
            </div>
        </div>


    <footer>
        <div class="footer-content">
            <p>Nom de la société : <strong>Société XYZ</strong></p>
            <p>Adresse : 123 Rue de l'Entreprise, Casablanca, Maroc</p>
            <p>Téléphone : +212 5XX XX XX XX | Fax : +212 5XX XX XX XX</p>
            <p>Email : contact@xyz.com</p>
            <p>Site Web : www.xyz.com</p>
        </div>
    </footer>
</body>
</html>
