@extends('layout')

@section('title')Мои работы@endsection

@section('main_content')

<div class="simple-works">
    <div class="works-title-section">
        <h1>Мои работы</h1>
        <p>Рисунки из творческого пути</p>
    </div>

    <div class="gallery">
        <!-- Работа 1 -->
        <div class="gallery-item">
            <div class="image-container">
                <img src="/images/1.png" 
                     alt="Работа 1" 
                     class="gallery-image">
            </div>
        </div>

        <!-- Работа 2 -->
        <div class="gallery-item">
            <div class="image-container">
                <img src="/images/2.png" 
                     alt="Работа 2" 
                     class="gallery-image">
            </div>
        </div>

        <!-- Работа 3 -->
        <div class="gallery-item">
            <div class="image-container">
                <img src="/images/3.png" 
                     alt="Работа 3" 
                     class="gallery-image">
            </div>
        </div>

        <!-- Добавьте больше работ по аналогии -->
    </div>

    <div class="works-footer">
        <a href="/" class="back-link">← Вернуться на главную</a>
        <p class="telegram-invite">Больше работ в моём <a href="https://t.me/hammelyArt">Telegram</a></p>
    </div>
</div>

<style>
    .simple-works {
        max-width: 1100px;
        margin: 60px auto;
        padding: 0 20px;
    }

    .works-title-section {
        text-align: center;
        margin-bottom: 50px;
    }

    .works-title-section h1 {
        font-size: 2.8rem;
        font-weight: 300;
        margin-bottom: 10px;
        color: #222;
    }

    .works-title-section p {
        color: #777;
        font-size: 1.1rem;
    }

    /* Галерея */
    .gallery {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
        margin-bottom: 60px;
    }

    .gallery-item {
        background: white;
        border-radius: 6px;
        overflow: hidden;
        transition: transform 0.3s ease;
    }

    .gallery-item:hover {
        transform: translateY(-5px);
    }

    .image-container {
        width: 100%;
        height: 0;
        padding-bottom: 100%; /* 4:3 = 3/4*100% = 75% */
        position: relative;
        overflow: hidden;
        background: #f8f8f8;
    }

    .gallery-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover; /* или contain */
    }

    .gallery-item:hover .gallery-image {
        transform: scale(1.05);
    }

    .image-caption {
        padding: 15px;
        text-align: center;
        color: #444;
        font-size: 1.1rem;
        border-top: 1px solid #eee;
    }

    /* Футер */
    .works-footer {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
        padding-top: 40px;
        border-top: 1px solid #eee;
    }

    .back-link {
        text-decoration: none;
        color: #555;
        font-size: 1.1rem;
        transition: color 0.2s ease;
    }

    .back-link:hover {
        color: #2c3e50;
    }

    .telegram-invite {
        color: #666;
        font-size: 1rem;
    }

    .telegram-invite a {
        color: #2c3e50;
        text-decoration: none;
        border-bottom: 1px solid transparent;
        transition: border-color 0.2s ease;
    }

    .telegram-invite a:hover {
        border-bottom: 1px solid #2c3e50;
    }

    /* Адаптивность */
    @media (max-width: 768px) {
        .gallery {
            grid-template-columns: 1fr;
            gap: 25px;
        }
        
        .works-title-section h1 {
            font-size: 2.2rem;
        }
        
        .image-container {
            height: 220px;
        }
    }
</style>

@endsection