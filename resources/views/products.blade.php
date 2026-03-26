@extends('layout.main')
@section('content')

    <div class="header2">
        <div class="header2_items">
            <a class="header2_item" href="{{route('product.index')}}">Все товары</a>
            @foreach($categories as $category)
                <a class="header2_item" href="{{route('product.index', ['category_id' => $category->id])}}">{{$category->name}} </a>
            @endforeach
        </div>
    </div>

    <section id="products">

        <div class="container">

                    <div class="products_content">
                        <div class="row">
                                <div class="col-lg-12">

                                    <div id="carouselExampleControls" style="margin-bottom: 40px; margin-top: 35px" class="carousel slide" data-ride="carousel">
                                        <div class="carousel-inner">
                                            <div class="carousel-item active">
                                                <img class="d-block w-100 h-100" src="public/assets/img/product_baner1.jpg" alt="First slide">
                                            </div>
                                            <div class="carousel-item">
                                                <img class="d-block w-100 h-100" src="public/assets/img/product_baner2.jpg" alt="First slide">
                                            </div>
                                            <div class="carousel-item">
                                                <img class="d-block w-100 h-100" src="public/assets/img/product_baner3.png" alt="First slide">
                                            </div>
                                            <div class="carousel-item">
                                                <img class="d-block w-100 h-100" src="public/assets/img/product_baner4.png" alt="First slide">
                                            </div>
                                            <div class="carousel-item">
                                                <img class="d-block w-100 h-100" src="public/assets/img/product_baner5.jpg" alt="First slide">
                                            </div>
                                        </div>
                                        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                            <span class="sr-only">Previous</span>
                                        </a>
                                        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                            <span class="sr-only">Next</span>
                                        </a>
                                    </div>

                                    <div class="col-lg-12 text-center">
                                        @if(session('messageNotAuth'))
                                            <div class="error_info">{{ session('messageNotAuth') }}</div>
                                        @endif

                                        @if(session('message'))
                                            <div class="access_info">{{ session('message') }}</div>
                                        @endif
                                    </div>

                                    <h4 style="margin-bottom: 15px; font-weight: 500; margin-top: 15px">Каталог</h4>

                                    @foreach($products as $product)
                                        <div class="col-lg-12 col-md-12 col-sm-12 products_item">
                                            @if(!(\Illuminate\Support\Facades\Auth::user()))
                                                <div class="product_item">
                                                    <div class="p_block">
                                                        <div class="status_img">
                                                            <p class="p_status">{{ $product->status }}</p>

                                                            <div class="block_img">
                                                                <img src="/public/{{ \Illuminate\Support\Facades\Storage::url($product->imagePath) }}" alt="image">
                                                            </div>

                                                            <div class="rating_review_mob">
                                                                <p class="rating">
                                                                    <svg style="color: #e31235; border: #e31235; margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                                                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                                    </svg>
                                                                    {{ $product->rating }}
                                                                </p>
                                                                <p class="product_review">{{ $product->review }}</p>
                                                            </div>
                                                        </div>

                                                        <div class="product_info">
                                                            <p class="p1"> {{ $product->name }} </p>
                                                            <div class="rating_review">
                                                                <p class="rating">
                                                                    <svg style="color: #e31235; border: #e31235; margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                                                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                                    </svg>
                                                                    {{ $product->rating }}
                                                                </p>
                                                                <p class="product_review">{{ $product->review }}</p>
                                                            </div>
                                                            <p class="p2"> {!! nl2br($product->description) !!} </p>
                                                        </div>
                                                    </div>

                                                    <div class="product_info2">
                                                        <form action="{{ route('products.addToBox', ['product' => $product]) }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                                <div class="price_discount">
                                                                    <p class="p3"> {{ $product->price }} ₽ </p>
                                                                    <p class="p4"> {{ $product->discount }} </p>
                                                                </div>

                                                                <button class="btn_addToCard">
                                                                    В корзину
                                                                </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endif


                                            <div class="product_item">
                                                @if(\Illuminate\Support\Facades\Auth::user())

                                                    <div class="p_block">
                                                        <div class="status_img">
                                                            <p class="p_status">{{ $product->status }}</p>

                                                            <div class="block_img">
                                                                <img src="/public/{{ \Illuminate\Support\Facades\Storage::url($product->imagePath) }}" alt="image">
                                                            </div>

                                                            <div class="rating_review_mob">
                                                                <p class="rating">
                                                                    <svg style="color: #e31235; border: #e31235; margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                                                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                                    </svg>
                                                                    {{ $product->rating }}
                                                                </p>
                                                                <p class="product_review">{{ $product->review }}</p>
                                                            </div>
                                                        </div>

                                                        <div class="product_info">
                                                            <p class="p1"> {{ $product->name }} </p>
                                                            <div class="rating_review">
                                                                <p class="rating">
                                                                    <svg style="color: #e31235; border: #e31235; margin-right: 5px" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                                                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                                                                    </svg>
                                                                    {{ $product->rating }}
                                                                </p>
                                                                <p class="product_review">{{ $product->review }}</p>
                                                            </div>
                                                            <p class="p2"> {!! nl2br($product->description) !!} </p>
                                                        </div>
                                                    </div>

                                                    <div class="product_info2">
                                                        <form action="{{ route('products.addToBox', ['product' => $product]) }}" method="post" enctype="multipart/form-data">
                                                            @csrf
                                                            <div class="price_discount">
                                                                <p class="p3"> {{ $product->price }} ₽ </p>
                                                                <p class="p4"> {{ $product->discount }} </p>
                                                            </div>

                                                            <button class="btn_addToCard">
                                                                В корзину
                                                            </button>
                                                        </form>

                                                        @if(\Illuminate\Support\Facades\Auth::user()->is_admin == 1)
                                                            <form class="block_admin" action=" {{ route('products.destroy', ['product' => $product]) }} " method="post">
                                                                @csrf
                                                                <button class="btn_delP">
                                                                    Удалить
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>


                                        </div>
                                    @endforeach
                                </div>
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

@endsection
