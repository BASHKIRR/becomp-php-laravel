@extends('layout.main')

@section('content2')

    <section id="products_add">
        <div class="container">
            <div class="products_add_content">
                <form action="{{ route('products.store') }}" method="post" enctype="multipart/form-data">
                    <h4 class="products_add_h4">Добавить новый товар</h4>

                    @csrf
                    <div class="error_info">@error('name') {{ $message }} @enderror</div>
                    <label for="name">Введите название</label>
                    <div class="products_add_input" data-validate = "Введите название">
                        <input class="input100" type="text" id="name" name="name" placeholder="Название" value="{{ old('name') }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info">@error('price') {{ $message }} @enderror</div>
                    <label for="price">Введите стоимость</label>
                    <div class="products_add_input" data-validate = "Введите стоимость">
                        <input class="input100" type="text" id="price" name="price" placeholder="Стоимость" value="{{ old('price') }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <label for="discount">Введите скидку</label>
                    <div class="products_add_input" data-validate = "Введите скидку">
                        <input class="input100" type="text" id="discount" name="discount" placeholder="Скидка" value="{{ old('discount') }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info">@error('category') {{ $message }} @enderror</div>
                    <label for="category_id">Выберите категорию</label>
                    <div class="products_add_input" data-validate = "Выберите категорию">
                        <select class="input100" id="category_id" required name="category_id">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info">@error('description') {{ $message }} @enderror</div>
                    <label for="description">Введите описание</label>
                    <div class="products_add_input" data-validate = "Введите описание">
                        <textarea style="height: 200px; padding: 15px 20px 15px 38px" class="input100" type="text" id="description" name="description" placeholder="Описание"></textarea>
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info">@error('rating') {{ $message }} @enderror</div>
                    <label for="rating">Введите рейтинг</label>
                    <div class="products_add_input" data-validate = "Введите рейтинг">
                        <input class="input100" type="text" id="rating" name="rating" placeholder="Рейтинг" value="{{ old('rating') }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info">@error('review') {{ $message }} @enderror</div>
                    <label for="review">Введите количество отзывов</label>
                    <div class="products_add_input" data-validate = "Введите количество отзывов">
                        <input class="input100" type="text" id="review" name="review" placeholder="Количество отзывов" value="{{ old('review') }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info">@error('status') {{ $message }} @enderror</div>
                    <label for="status">Введите статус</label>
                    <div class="products_add_input" data-validate = "Введите статус">
                        <input class="input100" type="text" id="status" name="status" placeholder="Статус" value="{{ old('status') }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info">@error('imagePath') {{ $message }} @enderror</div>
                    <label for="imagePath">Добавьте фото</label>
                    <div class="products_add_input" data-validate = "Добавьте фото">
                        <input type="file" id="imagePath" name="imagePath" />
                    </div>

                    <div style="margin-top: 55px; justify-content: center;" class="login-txt">
                        <button style="width: 370px;" class="login100-form-btn">
                            Добавить товар
                        </button>
                    </div>

                    @if(session('message'))
                        <div style="margin-top: 15px" class="access_info" >{{ session('message') }}</div>
                    @endif

                </form>
            </div>
        </div>
    </section>

    <footer id="myFooter" style="margin-top: 100px">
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
