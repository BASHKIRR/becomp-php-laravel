@extends('layout.main')

@section('content2')

    <section id="boxes">
        <div class="container">
            <h4 style="margin-bottom: 15px; font-weight: 500; margin-top: 15px">Корзина</h4>
                <div class="boxes_content">
                    <div class="row">
                        <div class="col-lg-12">

                            @foreach($boxes as $box)
                                <div class="col-lg-12 col-md-12 col-sm-12 boxes_item">
                                        <div class="product_item">

                                            <div class="p_block">
                                                <div class="box_img">
                                                    <img src="/public/{{ \Illuminate\Support\Facades\Storage::url($box->imagePath) }}" alt="image">
                                                </div>

                                                <div class="product_info">
                                                    <p class="p1"> {{ $box->name }} </p>
                                                    <p class="product_review"> В наличии </p>
                                                </div>

                                                <form style="width: 25px; margin-left: 20px" action="{{ route('box.destroy', ['box' => $box]) }}" method="post" enctype="multipart/form-data">
                                                    @csrf
                                                    <button class="btn box_btn_del2">
                                                        <svg class="box_btn_del bi bi-trash" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                                            <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                            <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4L4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>

                                            <div class="product_info2">
                                                <div class="price_discount">
                                                    <p class="p3"> {{ $box->price }} ₽ </p>
                                                </div>
                                            </div>

                                            <form action="{{ route('box.destroy', ['box' => $box]) }}" method="post" enctype="multipart/form-data">
                                                @csrf
                                                <button class="btn box_btn_del1">
                                                    <svg class="box_btn_del bi bi-trash" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                        <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4L4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                </div>
                            @endforeach

                            <p class="box_sum">Итоговая сумма: {{$totalPrice}} Р</p>
                                <form action="{{ route('box.offer') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="col-lg-12 mt-3 mb-3 justify-content-center" style="display: flex">
                                        <button type="submit" class="btn_offer">Оформить заказ</button>
                                    </div>
                                </form>

                                @if(session('messageNotAuth'))
                                    <div class="error_info" style="font-size: 20px">{{ session('messageNotAuth') }}</div>
                                @endif

                                @if(session('message'))
                                    <div class="access_info" style="font-size: 20px">{{ session('message') }}</div>
                                @endif
                        </div>
                    </div>
                </div>
        </div>
    </section>



@endsection
