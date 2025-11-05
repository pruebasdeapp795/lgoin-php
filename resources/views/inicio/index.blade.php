<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Notifier - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKx3G3z0n2kYt30773A/pE43L"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background-color: #f8f9fa;
        }
        .full-height {
            min-height: 100vh;
        }
        .role-card {
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid #dee2e6;
            border-radius: 0.75rem;
        }
        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        }
    </style>
</head>

<body class="d-flex align-items-center justify-content-center full-height">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">

                <div class="text-center mb-5">
                    <i class="fas fa-bell fa-2x text-primary mb-3"></i>
                    <h1 class="display-6 fw-bold mb-1">Notificador</h1>
                    
                </div>

                <div class="row g-4 justify-content-center">

                    <div class="col-md-6">
                        <div class="card role-card text-center p-4 shadow-sm h-100"
                            onclick="window.location.href='{{ route('login.admin') }}'">
                            <div class="card-body">
                                <i class="fas fa-shield-halved fa-3x text-primary mb-3"></i>
                                <h5 class="card-title fw-bold">Admin</h5>
                                <p class="card-text text-muted">Manage users, settings, and view system-wide reports.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card role-card text-center p-4 shadow-sm h-100"
                            onclick="window.location.href='{{ route('login.user') }}'">
                            <div class="card-body">
                                <i class="fas fa-user fa-3x text-primary mb-3"></i>
                                <h5 class="card-title fw-bold">User</h5>
                                <p class="card-text text-muted">View payment schedules and manage your notifications.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>
</body>

</html>