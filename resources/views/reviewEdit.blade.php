@extends('layout.main')

@section('content2')

    <section id="reviewEdit">
        <div class="reviewEdit">

            <div class="container">
                <h4 style="margin-bottom: 15px; font-weight: 500; margin-top: 35px">Редактирование отзыва</h4>
                <form action=" {{ route('review.update', ['review' => $review->id]) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="error_info">@error('name') {{ $message }} @enderror</div>
                    <label for="name">Введите имя</label>
                    <div class="products_add_input" data-validate = "Введите название">
                        <input class="input100" type="text" id="name" name="name" placeholder="Название" value="{{ $review->name }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info">@error('title') {{ $message }} @enderror</div>
                    <label for="title">Введите заголок</label>
                    <div class="products_add_input" data-validate = "Введите заголок">
                        <input class="input100" type="text" id="title" name="title" placeholder="Заголовок" value="{{ $review->title }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info">@error('text') {{ $message }} @enderror</div>
                    <label for="text">Введите описание</label>
                    <div class="products_add_input" data-validate = "Введите описание">
                        <input class="input100" type="text" id="text" name="text" placeholder="Описание" value="{{ $review->text }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <input style="width: 270px;" class="login100-form-btn" type="submit" value="Сохранить изменения">
                </form>
            </div>

        </div>
    </section>
@endsection
