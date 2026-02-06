<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu Navigation</title>
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

  <style>
   @import url("https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap");

/* =============== Globals ============== */
* {
  font-family: "Ubuntu", sans-serif;
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --blue: #248521;
  --white: #fff;
  --gray: #f5f5f5;
  --black1: #222;
  --black2: #999;
}

body {
  min-height: 100vh;
  overflow-x: hidden;
}

.container {
  position: relative;
  width: 100%;
}

/* =============== Navigation ================ */
.navigation {
  position: fixed;
  width: 300px;
  height: 100%;
  background: var(--blue);
  border-left: 10px solid var(--blue);
  transition: 0.5s;
  overflow: hidden;

}
.navigation.active {
  width: 80px;
}

.navigation ul {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  padding: 0px;
}

.navigation ul li {
  position: relative;
  width: 100%;
  list-style: none;
  border-top-left-radius: 30px;
  border-bottom-left-radius: 30px;

}

.navigation ul li:hover,
.navigation ul li.hovered {
  background-color: var(--white);
}

.navigation ul li:nth-child(1) {
  margin-bottom: 10px;
  pointer-events: none;
}

.navigation ul li a {
  position: relative;
  display: block;
  width: 100%;
  display: flex;
  text-decoration: none;
  color: var(--white);
  margin-bottom: -13px;
}
.navigation ul li:hover a,
.navigation ul li.hovered a {
  color: var(--blue);
}

.navigation ul li a .icon {
  position: relative;
  display: block;
  min-width: 50px;
  height: 100px;
  line-height: 70px;
  text-align: center;
}
.navigation ul li a .icon ion-icon {
  font-size: 10rem;

}

.navigation ul li a .title {
  position: relative;
  display: inline;
  padding: 0 5px;
  height: 60px;
  line-height: 50px;
  text-align: start;
  white-space: nowrap;
}
.navigation ul li a .icon ion-icon {
  font-size: 10rem; /* Change this value to the desired size */
}
/* --------- curve outside ---------- */
.navigation ul li:hover a::before,
.navigation ul li.hovered a::before {
  content: "";
  position: absolute;
  right: 0;
  top: -50px;
  width: 50px;
  height: 50px;
  background-color: transparent;
  border-radius: 50%;
  box-shadow: 35px 35px 0 10px var(--white);
  pointer-events: none;
}
.navigation ul li:hover a::after,
.navigation ul li.hovered a::after {
  content: "";
  position: absolute;
  right: 0;
  bottom: -50px;
  width: 50px;
  height: 50px;
  background-color: transparent;
  border-radius: 50%;
  box-shadow: 35px -35px 0 10px var(--white);
  pointer-events: none;
}

/* ===================== Main ===================== */
.main {
  position: absolute;
  width: calc(100% - 300px);
  left: 300px;
  min-height: 100vh;
  background: var(--white);
  transition: 0.5s;
}
.main.active {
  width: calc(100% - 80px);
  left: 80px;
}



.toggle {
  position: relative;
  width: 60px;
  height: 60px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 2.5rem;
  cursor: pointer;
}

.navigation.active ul li a .title {
  display: none;
}

.navigation.active ul li a ion-icon {
    margin-right: 10px; /* Espace horizontal entre l'icône et le texte */
  text-align: center;
  display: inline-block;
padding: 14px;
font-size: 1.6rem;

}


.navigation ion-icon {
  font-size: 1.4rem;
   /* Increase icon size when hovering over toggle */
}














/* ====================== Responsive Design ========================== */
@media (max-width: 991px) {
  .navigation {
    left: -300px;
  }
  .navigation.active {
    width: 300px;
    left: 0;
  }
  .main {
    width: 100%;
    left: 0;
  }
  .main.active {
    left: 300px;
  }

}



@media (max-width: 480px) {

  .navigation {
    width: 100%;
    left: -100%;
    z-index: 1000;
  }
  .navigation.active {
    width: 100%;
    left: 0;
  }
  .toggle {
    z-index: 10001;
  }
  .main.active .toggle {
    color: #fff;
    position: fixed;
    right: 0;
    left: initial;
  }
}


img {
    width: 60px;
    height: 60px;
    border-radius: 50%; /* Cercle parfait */
    border: 2px solid white; /* Bord blanc */
    object-fit: cover; /* S'assurer que l'image est bien contenue */
}

  </style>
</head>
<body>
  <!-- Navigation Bar -->
  <div class="navigation">

    <ul>
<a href="/test"><li>
    <img src="data:image/jpeg;base64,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" alt="" srcset=""></li></a>
<li>
    <a href="/souches">
        <span><ion-icon name="leaf"></ion-icon></span>
        <span class="title">Souches</span>
    </a>
</li>
<li>
    <a href="/types">
        <span><ion-icon name="file-tray-full-outline"></ion-icon></span>
        <span class="title">Types</span>
    </a>
</li>
<li>
    <a href="/consommations">
        <span><ion-icon name="bar-chart"></ion-icon></span>
        <span class="title">Consommations</span>
    </a>
</li>
<li>
    <a href="/eleveurs">
        <span><ion-icon name="person"></ion-icon></span>
        <span class="title">Éleveurs</span>
    </a>
</li>
<li>
    <a href="/sous_clients">
        <span><ion-icon name="people"></ion-icon></span>
        <span class="title">Clients</span>
    </a>
</li>
<li>
    <a href="/mouvements">
        <span><ion-icon name="analytics"></ion-icon></span>
        <span class="title">Mouvements</span>
    </a>
</li>
<li>
    <a href="/transporteurs">
        <span><ion-icon name="car"></ion-icon></span>
        <span class="title">Transporteurs</span>
    </a>
</li>
<li>
    <a href="/vehicules">
        <span><ion-icon name="car-sport"></ion-icon></span>
        <span class="title">Véhicules</span>
    </a>
</li>

<li>
    <a href="/frais_de_transportes">
        <span><ion-icon name="wallet"></ion-icon></span>
        <span class="title">Frais de Transport</span>
    </a>
</li>
<li>
    <a href="/bandes">
        <span><ion-icon name="grid"></ion-icon></span>
        <span class="title">Bandes</span>
    </a>
</li>
<li>
    <a href="/blocages">
        <span><ion-icon name="lock-closed"></ion-icon></span>
        <span class="title">BC Bloqués</span>
    </a>
</li>
<li>
    <a href="/GESTION">
        <span><ion-icon name="briefcase"></ion-icon></span>
        <span class="title">Gestion Caisse</span>
    </a>
</li>


  </div>
  <div class="main">
    <div class="topbar">
      <div class="toggle"><ion-icon name="menu-outline"></ion-icon></div>

    </div>


    <script>
        const toggle = document.querySelector('.toggle');
        const navigation = document.querySelector('.navigation');
        const main = document.querySelector('.main');

        toggle.onclick = function() {
          navigation.classList.toggle('active');
          main.classList.toggle('active');
        }

      </script>

</body>
</html>
