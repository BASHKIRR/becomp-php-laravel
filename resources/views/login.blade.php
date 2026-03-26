@extends('layout.main')
@section('content2')

    <div class="container-login100">
        <div class="wrap-login100">

            <form class="form-login" action=" {{ route('user.login') }} " method="post">
                <span class="login100-form-title">Авторизация</span>
                @csrf

                @if(session('message'))
                    <div class="error_info">{{ session('message') }}</div>
                @endif

                <div class="wrap-input100" data-validate = "Введите Логин">
                    <input class="input100" type="text" id="login" name="login" placeholder="Логин" value="{{ old('login') }}" />
                    <span class="focus-input100"></span>
                </div>

                <div class="wrap-input100" data-validate = "Введите Пароль">
                    <input class="input100" type="password" id="password" name="password" placeholder="Пароль"  />
                    <span class="focus-input100"></span>
                </div>

                <div class="login-txt">
                    <button  class="login100-form-btn">
                        Войти
                    </button>
                </div>

                <div class="login-txt">
                    <a href="register" class="login-txt1" style=" margin-left: auto; margin-right: auto;" >
                        Впервые на BECOMP? Пройдите регистрацию
                    </a>
                </div>
            </form>

        </div>
    </div>
@endsection
