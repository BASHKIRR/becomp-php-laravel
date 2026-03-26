@extends('layout.main')
@section('content2')

    <div class="container-login100">
        <div class="wrap-login100">

                <form class="form-login" action=" {{ route('user.store') }} " method="post">
                    <span class="login100-form-title">Регистрация</span>
                    @csrf
                    <div class="error_info"> @error('fullname')  {{ $message }} @enderror</div>
                    <div class="wrap-input100" data-validate = "Укажите ФИО">
                        <input class="input100" type="text" id="fullname" name="fullname" placeholder="Введите ФИО" value="{{ old('fullname') }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info"> @error('login') {{ $message }} @enderror</div>
                    <div class="wrap-input100" data-validate = "Укажите Логин">
                        <input class="input100" type="text" id="login" name="login" placeholder="Введите Логин" value="{{ old('login') }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info"> @error('email') {{ $message }} @enderror</div>
                    <div class="wrap-input100" data-validate = "Укажите Email">
                        <input class="input100" type="email" id="email" name="email" placeholder="Введите Email" value="{{ old('email') }}" />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info"> @error('password') {{ $message }} @enderror</div>
                    <div class="wrap-input100" data-validate = "Укажите Пароль">
                        <input class="input100" type="password" id="password" name="password" placeholder="Введите Пароль"  />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info"> @error('password_confirmation') {{ $message }} @enderror</div>
                    <div class="wrap-input100" data-validate = "Повторите пароль">
                        <input class="input100" type="password" id="password_confirmation" name="password_confirmation" placeholder="Проверка пароля"  />
                        <span class="focus-input100"></span>
                    </div>

                    <div class="error_info"> @error('agree') {{ $message }} @enderror</div>
                    <div class="reg-check">
                        <div class="reg-checkbox recover @error('agree') error @enderror">
                            <input class="input-checkbox100" id="consent" type="checkbox" name="agree">
                            <label class="label-checkbox100" for="consent">
                                Согласие на обработку персональных данных
                            </label>
                        </div>
                    </div>

                    <div class="login-txt">
                        <button  class="login100-form-btn">
                            Регистрация
                        </button>
                    </div>

                    <div class="login-txt">
                        <a href="login" class="login-txt1" style=" margin-left: auto; margin-right: auto;" >
                            Уже есть аккаунт? Пройдите авторизацию
                        </a>
                    </div>
                </form>
        </div>
    </div>
@endsection
