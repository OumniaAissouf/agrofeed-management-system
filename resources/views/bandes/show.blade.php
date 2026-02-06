<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la Bande</title>
    <style>
        /* Global Styles */
    /* Global Styles */
    .blue-effect {
        color: blue; /* Modifier la couleur du texte en bleu */
    }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #495057;
            font-size: 2rem;
            margin-bottom: 30px;
        }

        /* Detail Section */
        .details {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: space-between;
            margin-bottom: 30px;
            font-size: 16px;
            color: #495057;
        }
        .details p {
            margin: 5px 0;
            font-weight: 600;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        th, td {
            padding: 15px;
            text-align: left;
            font-size: 16px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #e9ecef;
        }

        /* Button Styles */
        .btn {
            background-color: #007bff;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            text-align: center;
            display: inline-block;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #c82333;
        }
        .btn-warning {
            background-color: #ffc107;
            color: #495057;
        }
        .btn-warning:hover {
            background-color: #e0a800;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .details {
                flex-direction: column;
                align-items: flex-start;
            }
            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Détails de la Bande</h1>

        <div class="details">
            <p><strong>Client :</strong> {{ $bande->client->nom_client }}</p>
            <p><strong>Souche :</strong> {{ $bande->souche->souch }}</p>
            <p><strong>Éleveur :</strong> {{ $bande->eleveur->code_eleveur }}</p>
            <p><strong>Effectif :</strong> {{ $bande->effectif }}</p>
            <p><strong>version :</strong> {{ $bande->version }}</p>

            <p><strong>Date de début :</strong> {{ $bande->date_debut }}</p>
        </div>

        <h3>Consommations Associées</h3>
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Quantité</th>
                    <th>Consommation</th>
                    <th>Date Début</th>
                    <th>Date Fin</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bande->rows as $row)
                    <tr id="row-{{ $row->id }}">
                        <td>{{ $row->type }}</td>

                        <td>{{ $row->quantite }}</td>
                        <td>{{ $row->consommation }}</td>
                        <td>{{ $row->date_debut }}</td>
                        <td>{{ $row->date_fin}}</td>
                        <td>
                            <!-- Modifier Button -->
                            <a href="{{ route('rows.edit', $row->id) }}" class="btn btn-warning">Modifier</a>

                            <!-- Supprimer Button -->
                            <form id="delete-form-{{ $row->id }}" action="{{ route('rows.destroy', $row->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $row->id }})">Supprimer</button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{ route('bandes.index') }}" class="btn">Annuler</a>
    </div>

</body>
</html>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Êtes-vous sûr ?',
            text: "Cette action est irréversible !",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                // Soumettre le formulaire
                document.getElementById(`delete-form-${id}`).submit();
            }
        });
    }

    // Updating the effectif after modification
    @if(session('updatedEffectifId'))
        const updatedEffectifId = {{ session('updatedEffectifId') }};
        const updatedEffectifValue = {{ session('updatedEffectifValue') }};
        document.querySelector(`#row-${updatedEffectifId} td:nth-child(4)`).textContent = updatedEffectifValue;
    @endif
</script>
