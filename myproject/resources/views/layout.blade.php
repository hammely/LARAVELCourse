<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container"> 
        <header class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-between py-3 mb-4 text-white border-bottom"> 
            <div class="col-md-3 mb-2 mb-md-0"> 
                <a href="/" class="d-inline-flex link-body-emphasis text-decoration-none"> 
                    <h1>MyProject</h1> 
                </a> 
            </div> 
            <ul class="nav col-12 col-md-auto mb-2 justify-content-center mb-md-0"> 
                <li><a href="/" class="nav-link px-2 link-secondary">Главная</a></li> 
                <li><a href="/about" class="nav-link px-2 link-secondary">Обо мне</a></li> 
                <li><a href="/art" class="nav-link px-2 link-secondary">Мои работы</a></li>  
            </ul> <div class="col-md-3 text-end"> 
                <button type="button" class="btn btn-light rounded-pill px-3" href="/review">Отзывы</button> 
            </div> 
        </header> 
    </div>
    <div class="container">
        @yield('main_content')
    </div>
</body>
</html>