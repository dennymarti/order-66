@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<div class="order-wrapper">
    @forelse ($orders as $order)
        <div class="box">
            <h1>Order {{ $order->id }}</h1>
            <p class="order-date">{{ $order->created_at?->timezone(_env('APP_TIMEZONE', 'UTC'))->format('d.m.Y H:i') }}</p>
            <div class="form-row">
                <h4>Bread: {{ $order->bread?->name }}</h4>
                <h4>Length: {{ $order->length?->cm }} cm</h4>
                <h4>Toppings: {{ $order->toppings->pluck('name')->join(', ') ?: 'none' }}</h4>
            </div>
            <div class="order-actions">
                <a class="link" href="/order/{{ $order->id }}/edit">Edit</a>
                <form class="inline-form" method="post" action="/order/{{ $order->id }}/delete"
                      onsubmit="return confirm('Delete order {{ $order->id }}?')">
                    <button class="link-button" type="submit">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <h1>There are no orders.</h1>
        <p class="form-text"><a class="link" href="/order">Order here</a></p>
    @endforelse
</div>
@endsection
