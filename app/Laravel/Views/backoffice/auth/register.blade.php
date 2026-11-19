<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>

    <style>
        body {
            background-color: #FCF9EC;
            font-family: "Inter", sans-serif;
            font-optical-sizing: auto;
            font-weight: 200;
            font-style: normal;
        }

        .container-fluid {
            padding: 0%;
            margin: 0%;
        }

        .web-title {
            font-family: "Playfair Display", serif;
            font-size: 1.65rem;
            font-style: italic;
            font-weight: 600;
            line-height: 1;
            letter-spacing: -0.01em;
            color: #222222;
            padding: 0;
            transition: color 0.2s ease;
        }

        body {
            background-color: #FCF9EC;
            font-family: "Inter", sans-serif;
            font-optical-sizing: auto;
            font-weight: 200;
            font-style: normal;
        }

        .container-fluid {
            padding: 0%;
            margin: 0%;
        }

        .auth-card {
            width: min(100%, 480px);
            margin-inline: auto;
        }

        @media (max-width: 575.98px) {
            .auth-card .card-body {
                padding: 1.25rem;
            }

            .auth-card footer {
                padding-inline: 1.25rem;
            }
        }

        @media (min-width: 1920px) {
            .auth-card {
                width: min(100%, 640px);
            }
        }
    </style>
    <title>{{ $page_title }}</title>
</head>

<body>
    <main class="container-fluid">
        <section class="d-flex flex-grow-1 align-items-center justify-content-center py-4">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="card shadow border-0 rounded-4 auth-card">
                            <div class="card-body p-4">
                                <header
                                    class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                                    <h3 class="h4 mb-0 fw-bold web-title">{{ $website_name }}</h3>
                                    <span class="badge text-bg-dark rounded-pill"><i
                                            class="bi bi-person-badge me-1"></i>Member
                                        Portal</span>
                                </header>

                                <h1 class="h2 fw-bold mb-2">Create your account</h1>
                                <p class="text-muted mb-4">Register with your details to join the portal.</p>

                                <form action="{{ route('backoffice.auth.store') }}" method="POST">
                                    @csrf
                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="register-name" name="name"
                                            placeholder="Juan Dela Cruz" autocomplete="name" spellcheck="false"
                                            required>
                                        <label for="register-name">Full name</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="text" class="form-control" id="register-username"
                                            name="username" placeholder="juan.dela.cruz" autocomplete="username"
                                            spellcheck="false" required>
                                        <label for="register-username">Username</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="email" class="form-control" id="register-email" name="email"
                                            placeholder="name@example.com" autocomplete="email" spellcheck="false"
                                            required>
                                        <label for="register-email">Email</label>
                                    </div>

                                    <div class="form-floating mb-3">
                                        <input type="password" class="form-control" id="register-password"
                                            name="password" placeholder="Password" autocomplete="new-password" required>
                                        <label for="register-password">Password</label>
                                    </div>

                                    <div class="form-floating mb-4">
                                        <input type="password" class="form-control" id="register-confirm-password"
                                            name="password_confirmation" placeholder="Confirm password"
                                            autocomplete="new-password" required>
                                        <label for="register-confirm-password">Confirm password</label>
                                    </div>

                                    <div class="form-check mb-4">
                                        <input class="form-check-input" type="checkbox" value="1"
                                            id="register-terms" required>
                                        <label class="form-check-label" for="register-terms">I agree to the terms and
                                            conditions.</label>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg"><i
                                                class="bi bi-person-plus me-2"></i>Create account</button>
                                    </div>
                                </form>
                            </div>
                            <hr>
                            <footer class="px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <p class="small text-muted mb-0">Already have an account? <a
                                        href="{{ route('backoffice.auth.login') }}"
                                        class="fw-semibold text-decoration-none"><i
                                            class="bi bi-box-arrow-in-right me-1"></i>Sign in.</a></p>
                                <p class="small text-muted mb-0">&copy; {{ date('Y') }} {{ $website_name }}</p>
                            </footer>
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </main>
</body>

</html>
