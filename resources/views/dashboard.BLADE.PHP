<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashbord</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f6f9;
    }

    .content {
      padding: 20px;
    }

    .hero-section {
      background-color: #4CAF50;
      color: white;
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
      padding: 30px;
      margin-bottom: 30px;
      text-align: center;
    }

    .hero-section h1 {
      font-size: 2.5rem;
      font-weight: bold;
    }

    .hero-section p {
      font-size: 1.2rem;
      font-weight: 500;
    }

    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0px 6px 18px rgba(0, 0, 0, 0.2);
    }

    .card h3 {
      font-size: 3rem;
      color: #5da708;
    }

    .card a {
      text-decoration: none;
      font-weight: bold;
      color: #333;
      font-size: 1.2rem;
    }

    .card a:hover {
      text-decoration: underline;
    }


    .row {
      margin-top: 30px;
    }
  </style>
</head>
<body>

  @include('nav')

  <div class="content">
    <div class="container">
      <section class="hero-section">
        <h1>Bienvenue, Administrateur</h1>
        <p>Gérez facilement toute l’alimentation animale avec nos outils modernes</p>
      </section>

      <div class="row">
        <div class="col-md-4">
            <a href="Accueil">
          <div class="card p-4 text-center">
            <h3><i class="fas fa-users text-primary"></i></h3>
            <h4 class="mt-3">Alf Chahda</a></h4>
            <p class="fs-5 fw-bold"></p>
          </div>
        </div>
        <div class="col-md-4">
            <a href="produits">
          <div class="card p-4 text-center">
            <h3><i class="fas fa-box text-success"></i></h3>
            <h4 class="mt-3">Produits</a></h4>
            <p class="fs-5 fw-bold"></p>
          </div>
        </div>
        <div class="col-md-4">
            <a href="services">
          <div class="card p-4 text-center">
            <h3><i class="fas fa-chart-line text-warning"></i></h3>
            <h4 class="mt-3">Services</a></h4>
            <p class="fs-5 fw-bold"></p>
          </div>
        </div>
      </div>
    </div>
  </div>



  <!-- Bootstrap JavaScript -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
