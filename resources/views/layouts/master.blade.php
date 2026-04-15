<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Tech Store</title>
    <link href="assets/img/favicon.png" rel="icon">
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&family=Poppins:wght@400;600&display=swap"
        rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

            <a href="{{ route('home') }}" class="logo d-flex align-items-center">
                <img src="{{ asset('assets/img/logo.svg') }}" alt="TechStore" height="70">
            </a>

            <nav id="navmenu" class="navmenu mx-auto">
                <ul>
                    <li><a href="{{ route('home') }}" class="active">Home</a></li>
                    <li><a href="{{ route('products.index') }}">Product</a></li>
                    <li><a href="{{ route('categories.index') }}">Categories</a></li>

                    @auth
                        <li><a href="{{ route('user.orders') }}">My Orders</a></li>
                        <li>
                            <a href="{{ route('cart.index') }}" class="position-relative d-flex align-items-center gap-1">
                                <i class="bi bi-cart3 fs-5"></i>
                                @if (Auth::user()->cart()->count() > 0)
                                    <span class="badge bg-danger rounded-pill" style="font-size:10px;">
                                        {{ Auth::user()->cart()->count() }}
                                    </span>
                                @endif
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" style="background:none; border:none; color:inherit; cursor:pointer;">
                                    Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>
    </header>

    <main class="main">

        @if (session('success'))
            <div class="alert alert-success text-center mb-0" role="alert"
                style="position:fixed; top:80px; left:50%; transform:translateX(-50%); z-index:9999; min-width:300px;">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
            </div>
            <script>
                setTimeout(() => {
                    document.querySelector('.alert').style.display = 'none';
                }, 3000);
            </script>
        @endif

        @if (session('error'))
            <div class="alert alert-danger text-center mb-0" role="alert"
                style="position:fixed; top:80px; left:50%; transform:translateX(-50%); z-index:9999; min-width:300px;">
                <i class="bi bi-x-circle"></i> {{ session('error') }}
            </div>
            <script>
                setTimeout(() => {
                    document.querySelector('.alert').style.display = 'none';
                }, 3000);
            </script>
        @endif

        <section id="hero" class="hero section dark-background">
            <img src="{{ asset('assets/img/ddw.png') }}" alt="" data-aos="fade-in">
            <div class="container text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <h2>Explore Our Tech Categories</h2>
                        <p>Your one-stop destination for the latest smartphones, high-performance laptops, and smart
                            gadgets.</p>
                        <a href="{{ route('products.index') }}" class="btn-get-started">View Collections</a>
                    </div>
                </div>
            </div>
        </section>

        @yield('content')

    </main>

    <footer id="footer" class="footer dark-background">
        <div class="container">
            <h3 class="sitename">TechStore</h3>
            <p>Your one-stop destination for the latest electronics, gadgets, and accessories at the best prices.</p>
            <div class="social-links d-flex justify-content-center">
                <a href=""><i class="bi bi-twitter-x"></i></a>
                <a href=""><i class="bi bi-facebook"></i></a>
                <a href=""><i class="bi bi-instagram"></i></a>
                <a href=""><i class="bi bi-skype"></i></a>
                <a href=""><i class="bi bi-linkedin"></i></a>
            </div>
            <div class="copyright">
                <p>Copyright © <span>TechStore</span> All Rights Reserved</p>
                <p>Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a></p>
            </div>
        </div>
    </footer>

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>
    <div id="preloader"></div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>

</body>

</html>
