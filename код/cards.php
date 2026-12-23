<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Дни недели — карточки Bootstrap 5.3</title>
    <!-- Bootstrap 5.3 (CSS + JS bundle) через CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container py-5">
        <h1 class="text-center mb-5 display-5 fw-semibold text-secondary">📅 Дни недели</h1>

        <!-- Сетка: 4 красных + 3 синих = 7 карточек -->
        <div class="row g-4 justify-content-center">

            <!-- ===== КРАСНЫЕ КАРТОЧКИ (4 шт.) ===== -->
            <!-- Понедельник -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-danger text-white shadow-sm h-100 border-0">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                        <span class="display-6 fw-bold mb-2">Пн</span>
                        <h2 class="card-title h4 mb-0">Понедельник</h2>
                    </div>
                </div>
            </div>

            <!-- Вторник -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-danger text-white shadow-sm h-100 border-0">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                        <span class="display-6 fw-bold mb-2">Вт</span>
                        <h2 class="card-title h4 mb-0">Вторник</h2>
                    </div>
                </div>
            </div>

            <!-- Среда -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-danger text-white shadow-sm h-100 border-0">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                        <span class="display-6 fw-bold mb-2">Ср</span>
                        <h2 class="card-title h4 mb-0">Среда</h2>
                    </div>
                </div>
            </div>

            <!-- Четверг -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-danger text-white shadow-sm h-100 border-0">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                        <span class="display-6 fw-bold mb-2">Чт</span>
                        <h2 class="card-title h4 mb-0">Четверг</h2>
                    </div>
                </div>
            </div>

            <!-- ===== СИНИЕ КАРТОЧКИ (3 шт.) ===== -->
            <!-- Пятница -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-primary text-white shadow-sm h-100 border-0">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                        <span class="display-6 fw-bold mb-2">Пт</span>
                        <h2 class="card-title h4 mb-0">Пятница</h2>
                    </div>
                </div>
            </div>

            <!-- Суббота -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-primary text-white shadow-sm h-100 border-0">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                        <span class="display-6 fw-bold mb-2">Сб</span>
                        <h2 class="card-title h4 mb-0">Суббота</h2>
                    </div>
                </div>
            </div>

            <!-- Воскресенье -->
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-primary text-white shadow-sm h-100 border-0">
                    <div class="card-body d-flex flex-column align-items-center justify-content-center py-4">
                        <span class="display-6 fw-bold mb-2">Вс</span>
                        <h2 class="card-title h4 mb-0">Воскресенье</h2>
                    </div>
                </div>
            </div>

        </div><!-- /.row -->
        <div class="d-grid gap-2">
            <button
                type="button"
                name=""
                id=""
                class="btn btn-primary"
            >
                Button
            </button>
        </div>
    </div><!-- /.container -->
</body>
</html>