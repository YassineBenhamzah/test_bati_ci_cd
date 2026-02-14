<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .navbar {
            background-color: #E2A651 !important;
        }

        ;

        .full-background {
            background-image: url('{{ asset('/images/bat.jpg') }}')
                /* Mets le bon chemin */
                background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            height: 100vh;
            /* Prend toute la hauteur de l'écran */
        }

        ;

        .margin-form {
            margin-left: 10%
        }

        ;
        $primary: #11998e;
        $secondary: #38ef7d;
        $white: #fff;
        $gray: #9b9b9b;

        .form__group {
            position: relative;
            padding: 15px 0 0;

            width: 10%;
        }

        .form__field {
            font-family: inherit;
            width: 40%;
            border: 0;
            border-bottom: 2px solid white;
            outline: 0;
            font-size: 1.3rem;
            color: $white;
            padding: 7px 0;
            background: transparent;
            transition: border-color 0.2s;

            &::placeholder {
                color: white;
            }

            &:placeholder-shown~.form__label {
                font-size: 1.3rem;
                cursor: text;
                top: 20px;
            }
        }

        .form__label {
            position: absolute;
            top: 0;
            display: block;
            transition: 0.2s;
            font-size: 1rem;
            color: $gray;
        }

        .form__field:focus {
            ~.form__label {
                position: absolute;
                top: 0;
                display: block;
                transition: 0.2s;
                font-size: 1rem;
                color: $primary;
                font-weight: 700;
            }

            padding-bottom: 6px;
            font-weight: 700;
            border-width: 3px;
            border-image: linear-gradient(to right, $primary, $secondary);
            border-image-slice: 1;
        }

        /* reset input */
        .form__field {

            &:required,
            &:invalid {
                box-shadow: none;
            }
        }
      
      .hero-section {
    background: url('/images/bat1.png') center/cover no-repeat;
    height: 100vh;
    display: flex;
    align-items: center;
    color: white;
    position: relative;
}

.hero-content h1, 
.hero-content h2 {
    font-weight: bold;
    text-shadow: 1px 1px 8px rgba(0,0,0,0.6); /* يخلي الكتابة تبان فوق الصورة */
}

.hero-content h2 span {
    color: #E2A651;
}

.hero-btn-primary {
    background-color: #E2A651;
    color: white;
    font-weight: 500;
    border-radius: 25px;
    padding: 10px 20px;
    transition: 0.3s;
}

.hero-btn-primary:hover {
    background-color: #c68a3f;
    transform: translateY(-3px);
}

.hero-btn-secondary {
    background-color: white;
    color: #E2A651;
    font-weight: 500;
    border-radius: 25px;
    padding: 10px 20px;
    transition: 0.3s;
}

.hero-btn-secondary:hover {
    background-color: #f7f7f7;
    color: #c68a3f;
    transform: translateY(-3px);
}

/* Card design */
.advantages-card {
    width: 22rem;
    background: linear-gradient(135deg, #E2A651, #d19643);
    border: none;
    border-radius: 15px;
    box-shadow: 0px 8px 25px rgba(0,0,0,0.3);
    padding: 20px;
    animation: fadeInUp 1s ease;
}

.advantages-card p {
    margin: 0.7rem 0;
    font-size: 1rem;
}

/* Animation */
@keyframes fadeInUp {
    from { transform: translateY(30px); opacity: 0; }
    to   { transform: translateY(0); opacity: 1; }
}

.experience-section {
    background-color: #02023e;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    padding: 40px 20px;
}

.highlight {
    color: #E2A651;
    font-weight: bold;
}

.experience-img {
    max-width: 90%;
    height: auto;
    object-fit: contain;
}

.experience-section h1 {
    font-weight: bold;
    margin-bottom: 10px;
}

.experience-section p {
    font-size: 1rem;
    line-height: 1.7;
    margin-bottom: 1rem;
}
/* Animation simple: fade-in + scale */
.animate-img {
    width: 120px;
    height: 120px;
    object-fit: cover;
    transition: transform 0.3s ease, opacity 0.3s ease;
    opacity: 0;
    transform: scale(0.8);
}

.animate-img.visible {
    opacity: 1;
    transform: scale(1);
}

/* Optional: hover effect */
.animate-img:hover {
    transform: scale(1.1);
}


    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg sticky-top" style="background-color:#E2A651;">
      <div class="container">
        <a class="navbar-brand" href="#">
          <img src="{{ asset('images/logo.png') }}" width="120" alt="Logo">
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navContent">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div id="navContent" class="collapse navbar-collapse justify-content-center">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Devenir Membre</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Publier une demande</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <i class="fa-solid fa-earth-americas"></i> Langues
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Français</a></li>
                <li><a class="dropdown-item" href="#">Anglais</a></li>
              </ul>
            </li>
          </ul>
          <a href="#" class="btn btn-dark">Connexion</a>
        </div>
      </div>
</nav>

  <div class="hero-section position-relative">
    <div class="container ms-md-5">
        <div class="hero-content">
            <h1>Trouvez l'artisan qu'il vous faut</h1>
            <h2>Près de chez <span>Vous</span></h2>
            <p class="mt-4">Home Artisan</p>
            <p>Votre partenaire de confiance</p>
            <div class="mt-5">
                <button class="btn hero-btn-primary me-2">Demandez un devis</button>
                <button class="btn hero-btn-secondary">Devenez membre</button>
            </div>
        </div>
    </div>

    <!-- Card flottante -->
    <div class="advantages-wrapper position-absolute start-50 translate-middle-x" style="bottom: -60px;">

        <div class="card advantages-card">
            <div class="card-body text-white">
                <p><i class="fa-solid fa-certificate me-2"></i> Des artisans qualifiés et vérifiés</p>
                <p><i class="fa-solid fa-certificate me-2"></i> Un gain de temps assuré</p>
                <p><i class="fa-solid fa-certificate me-2"></i> Un accompagnement personnalisé et des devis 100% GRATUITS</p>
            </div>
        </div>
    </div>
</div>




    <div class="experience-section">
        <!-- Statistiques -->
        <div class="container">
            <div class="row text-white text-center mb-5 mt-5">
                <div class="col-md">
                    <h3><span class="highlight">15+</span> années d'expérience</h3>
                </div>
                <div class="col-md">
                    <h3><span class="highlight">600+</span> projets</h3>
                </div>
                <div class="col-md">
                    <h3><span class="highlight">300+</span> artisans</h3>
                </div>
            </div>

            <!-- Section image + texte -->
            <div class="row align-items-center">
                <div class="col-md-6 text-center mb-4 mb-md-0">
                    <img src="{{ asset('images/bat2.png') }}" alt="Artisan"
                         class="img-fluid experience-img">
                </div>
                <div class="col-md-6 text-white">
                    <h1><span class="highlight">15 ans</span></h1>
                    <h1>d'expérience !</h1>
                    <p>
                        Home Artisan simplifie vos projets de travaux ! Que vous soyez un particulier en quête d’artisans 
                        qualifiés ou un professionnel cherchant des clients sérieux, notre plateforme vous accompagne à 
                        chaque étape.  
                    </p>
                    <p>
                        Profitez d’un service rapide, fiable et personnalisé pour concrétiser vos projets ou développer 
                        votre activité. Avec Home Artisan, efficacité et qualité sont au rendez-vous !
                    </p>
                    <p>
                        Nos artisans disposent d’une riche expérience acquise au fil des années, les rendant experts dans 
                        leur domaine. Nous veillons à ce que tous nos projets respectent les normes et codes de sécurité 
                        les plus récents afin de dépasser vos attentes.
                    </p>
                </div>
            </div>
        </div>
    </div>



<div class="py-5" style="background-color: #E2A651;">
    <!-- Etapes -->
    <div class="container">
        <div class="row text-center mb-4">
            <div class="col-12 col-md-3 mb-3 mb-md-0">
                <h5 class="fw-bold">Effectuez une demande <br> de devis</h5>
                <small class="text-dark fw-semibold">Étape 1</small>
            </div>
            <div class="col-12 col-md-3 mb-3 mb-md-0">
                <h5 class="fw-bold">Un expert Home Artisan vous contacte</h5>
                <small class="text-dark fw-semibold">Étape 2</small>
            </div>
            <div class="col-12 col-md-3 mb-3 mb-md-0">
                <h5 class="fw-bold">Mise en relation avec un artisan <br> et obtenez un <br> devis gratuit</h5>
                <small class="text-dark fw-semibold">Étape 3</small>
            </div>
            <div class="col-12 col-md-3 mb-3 mb-md-0">
                <h5 class="fw-bold">Sélectionnez le devis qui vous convient <br> et commencez vos travaux</h5>
                <small class="text-dark fw-semibold">Étape 4</small>
            </div>
        </div>

        <!-- Ligne décorative -->
        <div class="text-center">
            <img src="{{ asset('images/line2.png') }}" alt="Line" class="img-fluid" style="max-width: 900px;">
        </div>

        <!-- Packs -->
        <h1 class="mt-5 text-center fw-bold">Packs abonnements artisans</h1>

        <div class="row mt-4 mb-4 justify-content-center">
            <!-- Pack 1 -->
            <div class="col-12 col-md-4">
                <div class="card m-3 shadow-lg border-0" style="background-color: #02023e; color: white;">
                    <div class="card-body">
                        <h5 class="text-center mb-4">15,00 £ / projet</h5>
                        <div class="d-flex justify-content-center mb-4">
                            <button class="btn btn-warning rounded-pill px-4">Je choisis ce pack</button>
                        </div>
                        <ul class="list-unstyled ps-3">
                            <li><i class="fa-solid fa-certificate text-warning"></i> 20 à 100 projets par semaine</li>
                            <li><i class="fa-solid fa-certificate text-warning"></i> Accès prioritaire aux projets récents</li>
                            <li><i class="fa-solid fa-certificate text-warning"></i> Service client dédié 7/7</li>
                            <li><i class="fa-solid fa-certificate text-warning"></i> Commercial attitré</li>
                            <li><i class="fa-solid fa-certificate text-warning"></i> Modifications plannings à volonté</li>
                        </ul>
                        <div class="text-center mt-3">
                            <h5><span style="color: #E2A651;">GRANDS COMPTESs</span></h5>
                            <small class="text-light">Booster son activité</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pack 2 -->
            <div class="col-12 col-md-4">
                <div class="card m-3 shadow-lg border-0" style="background-color: #02023e; color: white;">
                    <div class="card-body">
                        <h5 class="text-center mb-4">25,00 £ / projet</h5>
                        <div class="d-flex justify-content-center mb-4">
                            <button class="btn btn-warning rounded-pill px-4">Je choisis ce pack</button>
                        </div>
                        <ul class="list-unstyled ps-3">
                            <li><i class="fa-solid fa-certificate text-warning"></i> 4 à 10 projets par semaine</li>
                            <li><i class="fa-solid fa-certificate text-warning"></i> Accès prioritaire aux projets récents</li>
                        </ul>
                        <div class="text-center mt-3">
                            <h5><span style="color: #E2A651;">CONFORT</span></h5>
                            <small class="text-light">Pour les artisans en croissance</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pack 3 -->
            <div class="col-12 col-md-4">
                <div class="card m-3 shadow-lg border-0" style="background-color: #02023e; color: white;">
                    <div class="card-body">
                        <h5 class="text-center mb-4">45,00 £ / projet</h5>
                        <div class="d-flex justify-content-center mb-4">
                            <button class="btn btn-warning rounded-pill px-4">Je choisis ce pack</button>
                        </div>
                        <ul class="list-unstyled ps-3">
                            <li><i class="fa-solid fa-certificate text-warning"></i> 4 à 10 rdv par semaine</li>
                            <li><i class="fa-solid fa-certificate text-warning"></i> Accès prioritaire aux projets récents</li>
                            <li><i class="fa-solid fa-certificate text-warning"></i> Service client du lundi au vendredi de 9h à 19h</li>
                            <li><i class="fa-solid fa-certificate text-warning"></i> Commercial attitré</li>
                        </ul>
                        <div class="text-center mt-3">
                            <h5><span style="color: #E2A651;">RDV CHASSE</span></h5>
                            <small class="text-light">Bien commencer</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



    <div style="width: 100%; background-color: #02023e; padding: 60px 0;">
    <div class="container text-center">
        <h1 class="mb-3" style="color: #E2A651;">Ce que vous pensez de Home Artisan !</h1>
        <h5 class="mb-5 text-white">PRENDRE LES AVIS ET LIER A LA PAGE GOOGLE MY BUSINESS</h5>

        <!-- Testimonial -->
        <div class="mb-5">
            <h4 class="text-white">Tom DeLonge</h4>
            <h5 class="text-white">CEO, Lexmark</h5>
        </div>

        <!-- Images avec animation -->
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <img src="{{ asset('images/1.png') }}" class="rounded animate-img" alt="">
            <img src="{{ asset('images/4.png') }}" class="rounded animate-img" alt="">
            <img src="{{ asset('images/3.png') }}" class="rounded animate-img" alt="">
        </div>
    </div>
</div>


    <div class="row" style="background: url('{{ asset('images/bat1.png') }}'); background-size: cover; background-position: center; padding: 60px 0;">
    <div class="text-center text-white mb-5">
        <h1>Obtenez un devis gratuit pour tous travaux</h1>
    </div>

    <div class="row justify-content-center">
        <!-- Formulaire -->
        <div class="col-md-8 mb-4">
            <div class="card rounded shadow" style="background-color:#E2A651; padding: 30px;">
                <h5 class="mb-3">Demande de devis</h5>
                <p>Remplissez ce formulaire et soyez appelé par nos services : Parlez à un expert et obtenez un devis gratuit pour vos travaux.</p>
                <form method="POST" action="{{ url('/store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="name" placeholder="Nom">
                        </div>
                        <div class="col-md-6">
                            <input type="email" class="form-control" name="email" placeholder="Email">
                        </div>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="telephone" placeholder="Téléphone">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" name="code_postal" placeholder="Code Postal">
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <textarea class="form-control" name="traveau" placeholder="Travaux souhaité" rows="4"></textarea>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button class="btn btn-dark btn-lg" type="submit">Envoyer ma demande</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-md-4 mb-4">
            <div class="card rounded shadow" style="background-color:#E2A651; padding: 30px;">
                <h5 class="text-center mb-4">Contact info</h5>
                <h6>Adresse</h6>
                <p>27 place de la Madeleine, 75008, Paris</p>

                <h6>Contact</h6>
                <p>Email : contact@home-artisan.fr</p>

                <h6>Horaire</h6>
                <p>Lundi - Vendredi 10:00 - 19:00</p>

                <h6>Des Questions ? Contactez-nous !</h6>
                <div class="d-grid gap-2 mt-3">
                    <button class="btn btn-dark btn-lg">Nous contacter</button>
                </div>
            </div>
        </div>
    </div>
</div>


    <div class="">
        <footer class="text-center text-lg-start text-white" style="background-color: #02023e">
            <!-- Grid container -->
            <div class=" p-4 pb-0">
                <!-- Section: Links -->
                <section class="">
                    <!--Grid row-->
                    <div class="row">
                        <div class="container d-flex justify-content-end">
                            <h4>contactez nous </h5>
                                <div class="form__group field">
                                    <input type="input" class="form__field ms-5" placeholder="Email"
                                        name="name" id='name' required />

                                </div>

                        </div>
                        <!-- Grid column -->
                        <div class="col-md-6 col-lg-3 col-xl-4 mx-auto mt-3">
                            <h6 class="text-uppercase mb-4 font-weight-bold">
                                A propos
                            </h6>
                            <p>
                                Home Artisan simplifie vos projets de travaux !
                                Que vous soyez un particulier en quête d’artisans qualifiés ou un professionnel
                                cherchant des clients sérieux, notre plateforme vous accompagne à chaque étape.
                                Profitez d’un service rapide, fiable et personnalisé pour concrétiser vos projets ou
                                développer votre activité.
                                Avec Home Artisan, efficacité et qualité sont au rendez-vous !
                            </p>
                        </div>
                        <!-- Grid column -->

                        <hr class="w-100 clearfix d-md-none" />

                        <!-- Grid column -->
                        <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                            <h6 class="text-uppercase mb-4 font-weight-bold">Adresse</h6>
                            <p>
                                <a class="text-white">27 place de la Madeleine, 75008, Paris</a>
                            </p>

                        </div>
                        <!-- Grid column -->

                        <hr class="w-100 clearfix d-md-none" />

                        <!-- Grid column -->
                        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mt-3">
                            <h6 class="text-uppercase mb-4 font-weight-bold">
                                Contact
                            </h6>
                            <p>
                                <a class="text-white">Email : contact@home-artisan.fr
                                </a>
                            </p>


                        </div>

                        <!-- Grid column -->
                        <hr class="w-100 clearfix d-md-none" />

                        <!-- Grid column -->
                        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                            <h6 class="text-uppercase mb-4 font-weight-bold">Liens</h6>
                            <p><i class="fas fa-home mr-3"></i> Home</p>
                            <p><i class="fas fa-envelope mr-3"></i> Devenir membre</p>
                            <p><i class="fas fa-phone mr-3"></i> Demande de devis</p>

                        </div>
                        <!-- Grid column -->
                    </div>
                    <!--Grid row-->
                </section>
                <!-- Section: Links -->

                <hr class="my-3">

                <!-- Section: Copyright -->
                <section class="p-3 pt-0">
                    <div class="row d-flex align-items-center">
                        <!-- Grid column -->

                        <!-- Grid column -->

                        <!-- Grid column -->
                        <div class="col-md-5 col-lg-4 ml-lg-0 text-center d-flex justify-content-center text-md-end">
                            <!-- Facebook -->
                            <a class="btn btn-outline-light btn-floating m-1" class="text-white" role="button"><i
                                    class="fab fa-facebook-f"></i></a>

                            <!-- Twitter -->
                            <a class="btn btn-outline-light btn-floating m-1" class="text-white" role="button"><i
                                    class="fab fa-twitter"></i></a>

                            <!-- Google -->
                            <a class="btn btn-outline-light btn-floating m-1" class="text-white" role="button"><i
                                    class="fab fa-google"></i></a>

                            <!-- Instagram -->
                            <a class="btn btn-outline-light btn-floating m-1" class="text-white" role="button"><i
                                    class="fab fa-instagram"></i></a>
                        </div>
                        <div>
                            <div class="col-md-7 col-lg-8 text-center text-md-start">
                                <!-- Copyright -->
                                <div class="p-3">
                                    © 2023 Copyright:
                                    <a class="text-white" href=""> All Rights Reserved</a>
                                </div>
                                <!-- Copyright -->
                            </div>
                        </div>
                        <!-- Grid column -->
                    </div>
                </section>
                <!-- Section: Copyright -->
            </div>
            <!-- Grid container -->
        </footer>
        <!-- Footer -->
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script>
    // Animation on scroll
    document.addEventListener('DOMContentLoaded', function() {
        const images = document.querySelectorAll('.animate-img');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if(entry.isIntersecting){
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.2 });

        images.forEach(img => observer.observe(img));
    });
</script>
</html>
