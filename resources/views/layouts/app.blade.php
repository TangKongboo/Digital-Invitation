<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>

        @yield('title', 'Wedding SaaS')

    </title>

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Icons -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {

            font-family: 'Poppins', sans-serif;

            background: #f8fafc;
        }

        .navbar-ui {

            background: white;

            box-shadow:
                0 5px 25px rgba(0, 0, 0, 0.05);

            padding: 18px 0;
        }

        .logo {

            font-size: 24px;

            font-weight: 800;

            color: #111827;

            text-decoration: none;
        }

        .logo span {

            color: #ec4899;
        }

        .nav-link {

            font-weight: 500;

            color: #475569 !important;
        }

        .nav-link:hover {

            color: #8b5cf6 !important;
        }

        .footer-ui {

            margin-top: 80px;

            background: white;

            border-top:
                1px solid #e2e8f0;

            padding: 25px 0;

            text-align: center;

            color: #64748b;
        }
    </style>

    @stack('styles')

</head>

<body>

    <!-- HEADER -->

    <nav class="navbar navbar-expand-lg navbar-ui">

        <div class="container">

            <a
                href="/dashboard"
                class="logo">

                Wed<span>Go</span>

            </a>

            <button
                class="navbar-toggler"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div
                class="collapse navbar-collapse"
                id="navbarNav">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/dashboard">

                            Dashboard

                        </a>

                    </li>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="{{ route('invitations.index') }}">

                            Invitations

                        </a>

                    </li>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="{{ route('analytics') }}">

                            Analytics

                        </a>

                    </li>

                    <li class="nav-item ms-lg-3">

                        <form
                            method="POST"
                            action="{{ route('logout') }}">

                            @csrf

                            <button
                                class="btn btn-dark rounded-pill px-4">

                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- PAGE CONTENT -->

    <div>

        @yield('content')

    </div>

    <!-- FOOTER -->

    <footer class="footer-ui">

        <div class="container">

            © {{ date('Y') }}

            WedGo Wedding SaaS.

            Built with Laravel & Bootstrap.

        </div>

    </footer>

    <!-- Bootstrap JS -->

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')

</body>

</html>