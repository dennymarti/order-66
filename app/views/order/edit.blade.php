@extends('layouts.app')

@section('title', 'Order ' . $order->id)

@section('content')
<form class="form" method="post" action="/order/{{ $order->id }}/update">
    <div class="box">
        <h1 class="form-title">Order {{ $order->id }}</h1>
    </div>

    <div class="box">
        @include('order._fields')
    </div>

    <div class="form-submit">
        <button class="submit" type="submit">Update</button>
    </div>
</form>
@endsection
