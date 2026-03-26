@extends('layout.main')

@section('content2')

    <section id="categories">
        <div class="container">
            <h4 style="margin-bottom: 15px; font-weight: 500; margin-top: 25px">Все категории</h4>

            @if(session('message'))
                <div class="access_info">{{ session('message') }}</div>
            @endif

            <table class="table mt-4">

                <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th style="width: 700px">Название</th>
                    <th>Действие</th>
                </tr>
                </thead>

                <tbody>
                @foreach($categories as $category)
                    <tr>
                        <th scope="row">{{ $category->id }}</th>
                        <td>{{ $category->name }}</td>
                        <td class="">

                            <form action=" {{ route('category.edit', ['category' => $category->id]) }} " method="post">
                                @csrf
                                <input class="btn_edit" type="submit" value="Редактировать">
                            </form>

                            <form action=" {{ route('category.destroy', ['category' => $category]) }} " method="post">
                                @csrf
                                <input class="btn_delP" type="submit" value="Удалить">
                            </form>

                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>

            <!-- Пагинация -->
            <div class="col-md-12">
                {{$categories->links()}}
            </div>

            <h4 style="margin-bottom: 15px; font-weight: 500; margin-top: 35px">Добавить новую категорию</h4>
            <form action=" {{ route('category.store') }} " method="post" enctype="multipart/form-data">
                @csrf
                <div class="error_info">@error('name') {{ $message }} @enderror</div>
                <div class="products_add_input" data-validate = "Введите категорию">
                    <input class="input100" type="text" id="name" name="name" value="{{ old('name') }}"/>
                    <span class="focus-input100"></span>
                </div>

                <input style="width: 270px;" class="login100-form-btn" type="submit" value="Создать категорию">
            </form>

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
