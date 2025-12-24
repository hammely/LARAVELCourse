@extends('layout')

@section('title')Обо мне@endsection

@section('main_content')

<div class="about-container">
    <div class="about-header">
        <h1 class="about-title">Обо мне</h1>
        <p class="about-subtitle">Немного информации о моём пути в разработке</p>
    </div>

    <div class="about-content">
        <div class="education-section">
            <h2 class="section-title">Образование</h2>
            <p class="section-text">
                Я учусь в <strong>Нижегородском государственном университете им. Н.И.Лобачевского</strong> 
                на 3 курсе направления <strong>"Прикладная информатика в экономике и финансах"</strong>.
            </p>
        </div>

        <div class="project-section">
            <h2 class="section-title">Этот проект</h2>
            <p class="section-text">
                Этот сайт — моё задание по дисциплине <strong>"Разработка web-приложений"</strong>. 
                В работе я использую <strong>Laravel</strong> и <strong>Bootstrap</strong>.
            </p>
        </div>

        <div class="hobby-section">
            <h2 class="section-title">Хобби</h2>
            <p class="section-text">
                Помимо программирования, я увлекаюсь <strong>рисованием</strong>. 
                Я веду телеграм-канал, где публикую свои работы.
            </p>
            <p class="section-text">
                Часть моих рисунков можно увидеть на странице 
                <a href="/works" class="content-link">Мои работы</a>.
            </p>
        </div>

        <div class="links-section">
            <div class="link-card">
                <span class="link-icon">→</span>
                <a href="/" class="link-text">На главную</a>
            </div>
            <div class="link-card">
                <span class="link-icon">→</span>
                <a href="/works" class="link-text">Мои работы</a>
            </div>
            <div class="link-card">
                <span class="link-icon">→</span>
                <a href="/reviews" class="link-text">Оставить отзыв</a>
            </div>
        </div>
    </div>
</div>

<style>
    .about-container {
        max-width: 800px;
        margin: 60px auto;
        padding: 0 20px;
    }

    .about-header {
        text-align: center;
        margin-bottom: 60px;
        padding-bottom: 30px;
        border-bottom: 1px solid #eee;
    }

    .about-title {
        font-size: 2.8rem;
        font-weight: 300;
        margin-bottom: 10px;
        color: #222;
    }

    .about-subtitle {
        color: #777;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
    }

    .about-content {
        max-width: 650px;
        margin: 0 auto;
    }

    .section-title {
        font-size: 1.4rem;
        font-weight: 500;
        margin: 40px 0 15px 0;
        color: #333;
        padding-bottom: 5px;
        border-bottom: 1px solid #f0f0f0;
    }

    .section-text {
        font-size: 1.1rem;
        line-height: 1.7;
        color: #444;
        margin-bottom: 20px;
    }

    .section-text strong {
        color: #2c3e50;
        font-weight: 500;
    }

    .content-link {
        color: #2c3e50;
        text-decoration: none;
        border-bottom: 1px solid transparent;
        transition: border-color 0.2s ease;
    }

    .content-link:hover {
        border-bottom: 1px solid #2c3e50;
    }

    .links-section {
        margin-top: 70px;
        padding-top: 40px;
        border-top: 1px solid #eee;
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
    }

    .link-card {
        display: flex;
        align-items: center;
        padding: 12px 24px;
        border: 1px solid #eee;
        border-radius: 6px;
        transition: all 0.2s ease;
        text-decoration: none;
        color: inherit;
        background: white;
    }

    .link-card:hover {
        border-color: #2c3e50;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .link-icon {
        margin-right: 10px;
        color: #777;
    }

    .link-text {
        text-decoration: none;
        color: #333;
        font-size: 1rem;
    }

    /* Адаптивность */
    @media (max-width: 768px) {
        .about-container {
            margin: 40px auto;
        }
        
        .about-title {
            font-size: 2.2rem;
        }
        
        .links-section {
            flex-direction: column;
            align-items: stretch;
        }
        
        .link-card {
            justify-content: center;
        }
    }
</style>

@endsection