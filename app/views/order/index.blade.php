@extends('layouts.app')

@section('title', 'Order')

@section('content')
<form class="form" method="post" action="/order/create">
    <div class="box">
        <h1 class="form-title">Order</h1>
    </div>

    <div class="box">
        @include('order._fields')
    </div>

    <div class="form-submit">
        <button class="submit" type="submit">Buy</button>
    </div>
</form>
@endsection
