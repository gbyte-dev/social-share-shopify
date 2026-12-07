@extends('layouts.public')

@section('title', '404 - Page Not Found')

@section('content')

<style>
    .sv-404 {
        min-height: 65vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 70px 20px;
        text-align: center;
    }

    .sv-404-inner {
        width: 100%;
        max-width: 620px;
    }

    .sv-404-code {
        font-size: clamp(100px, 20vw, 170px);
        font-weight: 850;
        line-height: 1;
        letter-spacing: -10px;
        background: linear-gradient(135deg, #6366f1, #a855f7);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        margin-bottom: 20px;
    }

    .sv-404-label {
        display: inline-block;
        padding: 7px 15px;
        border-radius: 30px;
        background: rgba(99, 102, 241, .1);
        color: #6366f1;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .sv-404 h1 {
        font-size: clamp(25px, 5vw, 36px);
        font-weight: 750;
        margin-bottom: 14px;
    }

    .sv-404-description {
        max-width: 460px;
        margin: 0 auto;
        color: #777;
        font-size: 15px;
        line-height: 1.8;
    }

    .sv-404-actions {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 30px;
    }

    .sv-404-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 155px;
        padding: 13px 22px;
        border-radius: 8px;
        border: 1px solid #6366f1;
        color: #6366f1;
        font-size: 14px;
        font-weight: 650;
        text-decoration: none;
        cursor: pointer;
        transition: .2s ease;
    }

    .sv-404-btn-primary {
        color: #fff;
        background: #6366f1;
    }

    .sv-404-btn:hover {
        transform: translateY(-2px);
        opacity: .9;
    }

    @media(max-width: 480px) {
        .sv-404-actions {
            flex-direction: column;
        }

        .sv-404-btn {
            width: 100%;
        }
    }
</style>

<section class="sv-404">
    <div class="sv-404-inner">

        <div class="sv-404-code">404</div>

        <span class="sv-404-label">PAGE NOT FOUND</span>

        <h1>Oops! This page is missing.</h1>

        <p class="sv-404-description">
            The page you're looking for may have been moved,
            deleted, or the URL might be incorrect.
            Let's get you back to where you belong.
        </p>

        <div class="sv-404-actions">
            <a href="{{ url('/') }}" class="sv-404-btn sv-404-btn-primary">
                Back to Home →
            </a>

            <button type="button"
                    class="sv-404-btn"
                    onclick="history.length > 1 ? history.back() : window.location.href='{{ url('/') }}'">
                ← Go Back
            </button>
        </div>

    </div>
</section>

@endsection
