<!-- resources/views/layouts/app.blade.php -->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Web</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>



        .content {
            padding: 20px;
        }

        /* Mobile responsive */

        /* Container for the search form */
.modern-search-form {
    max-width: 400px;
    margin: auto;
    position: relative;
    display: flex;
    align-items: center;
    border-radius: 25px;
    background-color: #f1f1f1;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

/* Search input field */
.modern-search-input {
    flex: 1;
    height: 45px;
    border: none;
    padding: 0 15px;
    font-size: 16px;
    background: transparent;
    color: #333;
}

.modern-search-input::placeholder {
    color: #999;
    font-style: italic;
}

.modern-search-input:focus {
    outline: none;
    background: #fff;
    box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.2);
}

/* Search button */
.modern-search-btn {
    width: 45px;
    height: 45px;
    border: none;
    background: #007bff;
    color: #fff;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    border-radius: 50%;
    position: absolute;
    right: 5px;
    top: 2px;
}

.modern-search-btn:hover {
    background-color: #0056b3;
    transform: scale(1.1);
}

    </style>
</head>
<body>

    <!-- Sidebar -->
    @include('nav')

    <!-- Page Content -->
    <div class="content">
        @yield('content') <!-- This is where the content of each page will go -->
    </div>


</body>
</html>
<script>
    // Masquer automatiquement le message de succès après 5 secondes
    setTimeout(function() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500); // Supprimer complètement après l'animation
        }
    }, 1000);
</script>
