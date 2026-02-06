<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALUMNI APP</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="bootstrap/font/bootstrap-icons.css">
    <!-- Ladda -->
    <link rel="stylesheet" href="plugins/ladda/ladda-themeless.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="plugins/sweetalert2/borderless/borderless.css">

    <!-- Scripts -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="bootstrap/js/bootstrap.bundle.js"></script>
    <script src="plugins/ladda/ladda.jquery.min.js"></script>
    <script src="plugins/sweetalert2/sweetalert2.js"></script>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-md navbar-info bg-info shadow-sm">
        <div class="container">
            <a href="?page=home" class="navbar-brand fw-bold text-light">WEB-3-2025</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#divNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-end" id="divNav">
                <ul class="navbar-nav">

                    <li class="nav-item">
                        <a href="?page=home" class="nav-link text-light rounded-2">
                            <i class="bi bi-house"></i> Home
                        </a>
                    </li>

                    <!-- Input Dropdown -->
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle text-light" data-bs-toggle="dropdown">
                            <i class="bi bi-pencil"></i> Input
                        </a>
                        <ul class="dropdown-menu mt-2 bg-info border-0 rounded-0 p-1">
                            <li>
                                <a href="?page=fakuldade" class="dropdown-item">
                                    <i class="bi bi-pencil"></i> Faculdade
                                </a>
                            </li>
                            <li>
                                <a href="?page=departamentu" class="dropdown-item">
                                    <i class="bi bi-pencil"></i> Departamentu
                                </a>
                            </li>
                            <li>
                                <a href="?page=alumni" class="dropdown-item">
                                    <i class="bi bi-person"></i> Alumni
                                </a>
                            </li>
                            <li>
                                <a href="?page=anoletivu" class="dropdown-item">
                                    <i class="bi bi-pencil"></i> Ano-Letivu
                                </a>
                            </li>
                            <li>
                                <a href="?page=nivels" class="dropdown-item">
                                    <i class="bi bi-pencil"></i> Nivel-Estudu
                                </a>
                            </li>
                        </ul>
                    </li>
                    <!-- End Input Dropdown -->

                    <li class="nav-item">
                        <a href="#" class="nav-link text-light"><i class="bi bi-gear"></i> Process</a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link text-light"><i class="bi bi-printer"></i> Output</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
    <!-- End Navbar -->

    <!-- Container -->
    <div class="container mt-5">
        <?php include 'conten.php'; ?>
    </div>
    <!-- End Container -->

</body>
</html>
