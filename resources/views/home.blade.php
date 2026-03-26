@extends('layout.main')

@section('content2')

    <!------------- Стиль для модального окна ------------>
    <link rel="stylesheet" href="/public/assets/css/lightbox.css">

    <!--------------- Стартовая картинка ---------------->
    <section id="hero" class="d-flex align-items-center justify-content-center">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <h1>BECOMP</h1>
                    <h3>Добро пожаловать в интернет магазин компьютерной техники BECOMP. <br>
                    Мы являемся лидерами в своей сфере.</h3>
                </div>
            </div>
        </div>
    </section>
    <!-------------- КОНЕЦ Стартовая картинка ----------------->

    <!------------------ Карусель О BECOMP --------------->
    <div class="container mt-5">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6 mb-3">
                <div id="carouselExampleSlidesOnly" class="carousel slide carousel-fade"  data-interval="6500" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img class="d-block w-100" src="public/assets/img/carousel1.jpg" alt="First slide">
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100" src="public/assets/img/carousel2.jpg" alt="Second slide">
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100" src="public/assets/img/carousel3.jpg" alt="Third slide">
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100" src="public/assets/img/carousel4.jpg" alt="Third slide">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8 col-md-6">
                <p style="text-align: left; line-height: 2; font-size: 17px; letter-spacing: 1px;">
                    BECOMP - это интернет-магазин компьютерной техники. За два года опыта в области
                    продаж брендированных компьютерных товаров мы стали магазином мирового уровня.
                    Бессменное лидерство на рынке России начиная с 2019 года
                    является убедительным доказательством высокого доверия пользователей наших продуктов.
                    <br> Наш адрес: г. Челябинск, ТРК Родник, 2 этаж.
                    <!--
                    «BECOMP» – одна из крупнейших сетей по продаже компьютерной техники.

                    <br>В инфраструктуре компании интернет-магазина BECOMP, торговая точка в ТРК «Родник» г. Челябинск.

                    <br>В продуктовом портфеле порядка 37 мировых брендов и 70 000 наименований компьютерной, комплектующих
                    и периферии. Весь товар сертифицирован и имеет гарантию 1-2 года. На рынке с 2019 года.

                    <br>Магазин самостоятельно устанавливает размеры торговых надбавок и наценок на продукцию. Размер наценок и надбавок устанавливается на основе реального спроса и предложения на предлагаемый товар с учетом покрытия издержек и получения прибыли.
                    -->
                </p>
            </div>

        </div>
    </div>
    <!-------------- Конец Карусель О BECOMP ------------------>

    <!----------------- start features Area ---------------->
    <section class="features-area section_gap">
        <div class="container">
            <div class="row features-inner">
                <!-- single features -->
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="single-features">
                        <div class="f-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" fill="currentColor" class="bi bi-truck" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M0 3.5A1.5 1.5 0 0 1 1.5 2h9A1.5 1.5 0 0 1 12 3.5V5h1.02a1.5 1.5 0 0 1 1.17.563l1.481 1.85a1.5 1.5 0 0 1 .329.938V10.5a1.5 1.5 0 0 1-1.5 1.5H14a2 2 0 1 1-4 0H5a2 2 0 1 1-3.998-.085A1.5 1.5 0 0 1 0 10.5v-7zm1.294 7.456A1.999 1.999 0 0 1 4.732 11h5.536a2.01 2.01 0 0 1 .732-.732V3.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5v7a.5.5 0 0 0 .294.456zM12 10a2 2 0 0 1 1.732 1h.768a.5.5 0 0 0 .5-.5V8.35a.5.5 0 0 0-.11-.312l-1.48-1.85A.5.5 0 0 0 13.02 6H12v4zm-9 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm9 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
                            </svg>
                        </div>
                        <h6>Быстрая доставка</h6>
                        <p>Доставим в удобное для вас время</p>
                    </div>
                </div>
                <!-- single features -->
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="single-features">
                        <div class="f-icon">
                            <svg width="2em" height="2em" viewBox="0 0 16 16" class="bi bi-patch-check" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M10.273 2.513l-.921-.944.715-.698.622.637.89-.011a2.89 2.89 0 0 1 2.924 2.924l-.01.89.636.622a2.89 2.89 0 0 1 0 4.134l-.637.622.011.89a2.89 2.89 0 0 1-2.924 2.924l-.89-.01-.622.636a2.89 2.89 0 0 1-4.134 0l-.622-.637-.89.011a2.89 2.89 0 0 1-2.924-2.924l.01-.89-.636-.622a2.89 2.89 0 0 1 0-4.134l.637-.622-.011-.89a2.89 2.89 0 0 1 2.924-2.924l.89.01.622-.636a2.89 2.89 0 0 1 4.134 0l-.715.698a1.89 1.89 0 0 0-2.704 0l-.92.944-1.32-.016a1.89 1.89 0 0 0-1.911 1.912l.016 1.318-.944.921a1.89 1.89 0 0 0 0 2.704l.944.92-.016 1.32a1.89 1.89 0 0 0 1.912 1.911l1.318-.016.921.944a1.89 1.89 0 0 0 2.704 0l.92-.944 1.32.016a1.89 1.89 0 0 0 1.911-1.912l-.016-1.318.944-.921a1.89 1.89 0 0 0 0-2.704l-.944-.92.016-1.32a1.89 1.89 0 0 0-1.912-1.911l-1.318.016z"/>
                                <path fill-rule="evenodd" d="M10.354 6.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                            </svg>
                        </div>
                        <h6>Гарантия качества</h6>
                        <p>Весь товар сертифицирован</p>
                    </div>
                </div>
                <!-- single features -->
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="single-features">
                        <div class="f-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" fill="currentColor" class="bi bi-headset" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M8 1a5 5 0 0 0-5 5v4.5H2V6a6 6 0 1 1 12 0v4.5h-1V6a5 5 0 0 0-5-5z"/>
                                <path d="M11 8a1 1 0 0 1 1-1h2v4a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1V8zM5 8a1 1 0 0 0-1-1H2v4a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1V8z"/>
                                <path fill-rule="evenodd" d="M13.5 8.5a.5.5 0 0 1 .5.5v3a2.5 2.5 0 0 1-2.5 2.5H8a.5.5 0 0 1 0-1h3.5A1.5 1.5 0 0 0 13 12V9a.5.5 0 0 1 .5-.5z"/>
                                <path d="M6.5 14a1 1 0 0 1 1-1h1a1 1 0 1 1 0 2h-1a1 1 0 0 1-1-1z"/>
                            </svg>
                        </div>
                        <h6>24/7 Поддержка</h6>
                        <p>Ответим на все вопросы</p>
                    </div>
                </div>
                <!-- single features -->
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="single-features">
                        <div class="f-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" fill="currentColor" class="bi bi-credit-card" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v1h14V4a1 1 0 0 0-1-1H2zm13 4H1v5a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V7z"/>
                                <path d="M2 10a1 1 0 0 1 1-1h1a1 1 0 0 1 1 1v1a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1v-1z"/>
                            </svg>
                        </div>
                        <h6>Безопасная оплата</h6>
                        <p>Гарантируем безопасность оплаты</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--------------- end features Area ---------------->

    <!--------------------- Parallax ------------->
    <section>
        <div class="parallax">
            <div class="parallax__layer_1 parallax__layer--back"></div>
        </div>
    </section>
    <!-------------------- Parallax ----------------->

    <!---------------- Галерея пользователей ------------------->
    <section class="gallery mt-5">
    <div class="container mt-5">
        <h4 class="my-3 text-center">Галерея готовых сборок от пользователей</h4>
        <div id="gallery_blocks" class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-4">
                        <a href="public/assets/img/gallery1.jpg" data-lightbox="gallery"><img class="w-100" src="public/assets/img/gallery1.jpg" alt="no-image"></a>
                    </div>
                    <div class="col-lg-4">
                        <a href="public/assets/img/gallery2.jpg" data-lightbox="gallery"><img class="w-100"  src="public/assets/img/gallery2.jpg" alt="no-image"></a>
                    </div>
                    <div class="col-lg-4">
                        <a href="public/assets/img/gallery3.jpg" data-lightbox="gallery"><img class="w-100"  src="public/assets/img/gallery3.jpg" alt="no-image"></a>
                    </div>
                </div>
                <div id="gallery_hidden" class="row mt-3">
                    <div class="col-lg-4">
                        <a href="public/assets/img/gallery4.jpg" data-lightbox="gallery"><img class="w-100" src="public/assets/img/gallery4.jpg" alt="no-image"></a>
                    </div>
                    <div class="col-lg-4">
                        <a href="public/assets/img/gallery5.jpg" data-lightbox="gallery"><img class="w-100"  src="public/assets/img/gallery5.jpg" alt="no-image"></a>
                    </div>
                    <div class="col-lg-4">
                        <a href="public/assets/img/gallery6.jpg" data-lightbox="gallery"><img class="w-100"  src="public/assets/img/gallery6.jpg" alt="no-image"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>
    <!----------------- Конец Галерея пользователей ----------------->

    <!----------- Старт goBuy --------------->
    <section class="goBuy mt-5">
        <div class="container">
            <h4 class="mt-5 text-center">Мы предлагаем лучшую цену на рынке</h4>
            <h6 style="font-weight: 300" class="text-center">И это не пустые слова! Проверьте сами</h6>
        </div>
        <div class="bgClass mt-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center">
                        <a href="/products"  type="submit" class="btn text-center">За покупками</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!---------------- Конец goBuy ----------------->

    <!------------- СТАРТ ОТЗЫВЫ ------------>
    <div class="review mt-5">
        <!-- Все ошибки вывод
        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
            -->

        <form action="{{ route('reviewStore') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="container">
            <h4 class="my-3 text-center">Оставьте отзыв</h4>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <div class="row">

                        <div class="col-lg-6 col-md-6 col-sm-6">
                        <div class="error_info">@error('name') {{ $message }} @enderror</div>
                        <div style="width: 100%" class="products_add_input" data-validate = "Введите название">
                            <input class="input100" type="text" id="name" name="name" placeholder="Имя" value="{{ old('name') }}" />
                            <span class="focus-input100"></span>
                        </div>
                        </div>

                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="error_info">@error('title') {{ $message }} @enderror</div>
                            <div style="width: 100%" class="products_add_input" data-validate = "Введите заголовок">
                                <input class="input100" type="text" id="title" name="title" placeholder="Заголовок" value="{{ old('title') }}" />
                                <span class="focus-input100"></span>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="error_info">@error('text') {{ $message }} @enderror</div>
                    <div style="width: 100%" class="products_add_input" data-validate = "Ваш отзыв">
                        <textarea style="height: 200px; padding: 15px 20px 15px 38px" class="input100" type="text" id="text" name="text" placeholder="Ваш отзыв"></textarea>
                        <span class="focus-input100"></span>
                    </div>
                </div>

                <div style="display: flex" class="col-lg-12 justify-content-center">
                    <button style="width: 270px;" type="submit" class="login100-form-btn">Отправить</button>
                </div>

                <div class="col-lg-12 mt-3">
                    @if(session('messageNotAuth'))
                        <div class="error_info">{{ session('messageNotAuth') }}</div>
                    @endif

                    @if(session('message'))
                        <div class="access_info">{{ session('message') }}</div>
                    @endif
                </div>

            </div>
        </div>
        </form>
    </div>
    <!------------- КОНЕЦ ОТЗЫВЫ ------------>


    <section id="allReviews" class="mt-5">
        <div class="container">
            <h4 class="text-center mb-4">Все отзывы - {{ $reviewsCount }}</h4>
            <div class="col-lg-12">
                <div class="row">
                    @foreach($reviews as $review)
                        <div class="col-lg-12">
                            <div class="catalog_reviews" >
                                <div class="reviews_user">
                                    <svg style="margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="2em" height="2em" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                        <path d="M13.468 12.37C12.758 11.226 11.195 10 8 10s-4.757 1.225-5.468 2.37A6.987 6.987 0 0 0 8 15a6.987 6.987 0 0 0 5.468-2.63z"/>
                                        <path fill-rule="evenodd" d="M8 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                                        <path fill-rule="evenodd" d="M8 1a7 7 0 1 0 0 14A7 7 0 0 0 8 1zM0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8z"/>
                                    </svg>
                                    {{ $review->name }}
                                </div>
                                <h5 style="font-weight: 500"> {{ $review->title }} </h5>
                                <h6 style="font-weight: 300">Комментарий:</h6>
                                {{ $review->text }}
                                <div class="reviews_data">
                                    {{ $review->created_at }}
                                </div>

                                @if(\Illuminate\Support\Facades\Auth::user())
                                @if(\Illuminate\Support\Facades\Auth::user()->is_admin == 1)

                                        <form action=" {{ route('review.edit', ['review' => $review->id]) }} " method="post">
                                            @csrf
                                            <input class="btn_edit" type="submit" value="Редактировать">
                                        </form>

                                        <form action=" {{ route('review.destroy', ['review' => $review]) }} " method="post">
                                            @csrf
                                            <input class="btn_delP" type="submit" value="Удалить">
                                        </form>

                                @endif
                                @endif

                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- Пагинация -->
                <div class="col-md-12">
                    {{$reviews->links()}}
                </div>

            </div>
        </div>
    </section>

    <footer id="myFooter">
        <div class="container">
            <div class="row">
                <div class="col-sm-4">
                    <h5>Покупателям</h5>
                    <ul>
                        <li><a href="/products">Каталог</a></li>
                        <li><a href="/home">Главная</a></li>
                        <li><a href="{{ route('user.indexLogin') }}">Войти</a></li>
                    </ul>
                </div>
                <div class="col-sm-4">
                    <h5>Контакты</h5>
                    <ul class="info">
                        <li>Телефон: 8 904 300-28-82</li>
                        <li>E-mail: abdulin.01@mail.ru</li>
                        <li>Адрес: г. Челябинск, ТРК Родник</li>
                    </ul>
                </div>
                <div class="col-sm-4">
                    <h5>Информация</h5>
                    <ul class="info">
                        <li>пн-пт 09:00 до 21:00</li>
                        <li>сб-вс 10:00 до 22:00</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-copyright">
            <p style="margin-top: 10px; margin-bottom: 10px">© BECOMP 2021 Все права защищены</p>
        </div>

    </footer>



    <!-- JS для модального окна -->
    <script src="public/assets/js/lightbox-plus-jquery.min.js"></script>


@endsection
