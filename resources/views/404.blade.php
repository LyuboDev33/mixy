
<x-frontend>

    @section('SEO')
        <title>Страница 404 | Микси</title>
        <meta name="robots" content="noindex, follow">
    @endsection

    <section class="ars-pg-404">
        <div class="ars-pg-404__bg" aria-hidden="true"></div>

        <div class="ars-container ars-pg-404__inner">

            <div class="ars-pg-404__code" aria-hidden="true">
                <span>4</span>
                <span>0</span>
                <span>4</span>
            </div>

            <h1>Опа! Тази страница си е взела почивен ден.</h1>

            <p>
                Страницата, която търсите, може да е преместена или връзката вече да не е актуална.
                Нека ви помогнем да се върнете на правилното място.
            </p>

            <div class="ars-pg-404__links">

                <a class="ars-btn ars-btn--primary" href="{{ url('/') }}">
                    <i class="ars-core-icon ars-icon ars-i-home-alt" aria-hidden="true"></i>
                    Към началната страница
                </a>

                <a class="ars-btn ars-btn--outline" href="{{ url('/contact') }}">
                    Свържете се с нас
                </a>

            </div>

        </div>
    </section>

</x-frontend>
