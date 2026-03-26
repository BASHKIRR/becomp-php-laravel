@extends('layout.main')

@section('content2')

    <section id="categoriesEdit">
        <div class="categoriesEdit">

            <div class="container">
                <h4 style="margin-bottom: 15px; font-weight: 500; margin-top: 35px">Редактирование категории</h4>
                <form action=" {{ route('category.update', ['category' => $category->id]) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="error_info">@error('name') {{ $message }} @enderror</div>
                    <label for="name">Введите название</label>
                    <div class="products_add_input" data-validate = "Введите название">
                        <input class="input100" type="text" id="name" name="name" placeholder="Название" value="{{ $category->name }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <input style="width: 270px;" class="login100-form-btn" type="submit" value="Сохранить изменения">
                </form>
            </div>

        </div>
    </section>
@endsection
