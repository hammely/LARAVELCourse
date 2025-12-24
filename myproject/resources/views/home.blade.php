@extends('layout')

@section('title')Главная старница@endsection

@section('main_content')
<div class="minimal-container">
    <div class="intro-section">
        <h1 class="intro-title">Привет, я Hammely</h1>
        <p class="intro-text">
            Это мой учебный проект по веб-разработке. 
            Здесь я практикую создание сайтов и изучаю современные технологии.
        </p>
        <div class="links-section">
            <p>Подробнее обо мне на странице <a href="/about" class="minimal-link">Обо мне</a></p>
            <p>Мои работы можете увидеть на странице <a href="/works" class="minimal-link">Мои работы</a></p>
            <p>Вы можете оставить отзыв на странице <a href="/reviews" class="minimal-link">Отзывы</a></p>
        </div>
    </div>
</div>

<style>
    .minimal-container {
        max-width: 800px;
        margin: 60px auto;
        padding: 0 20px;
    }

    .intro-section {
        text-align: center;
        padding: 40px 20px;
    }

    .intro-title {
        font-size: 2.5rem;
        font-weight: 300;
        margin-bottom: 30px;
        color: #333;
        letter-spacing: -0.5px;
    }

    .intro-text {
        font-size: 1.2rem;
        line-height: 1.6;
        color: #555;
        margin-bottom: 40px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .links-section {
        margin-top: 50px;
        padding-top: 30px;
        border-top: 1px solid #eee;
    }

    .links-section p {
        margin: 15px 0;
        font-size: 1.1rem;
        color: #444;
    }

    .minimal-link {
        color: #2c3e50;
        text-decoration: none;
        font-weight: 500;
        border-bottom: 1px solid transparent;
        transition: border-color 0.2s ease;
    }

    .minimal-link:hover {
        border-bottom: 1px solid #2c3e50;
    }

    /* Адаптивность */
    @media (max-width: 768px) {
        .intro-title {
            font-size: 2rem;
        }
        
        .intro-text {
            font-size: 1.1rem;
        }
        
        .minimal-container {
            margin: 40px auto;
        }
    }
</style>

@endsection