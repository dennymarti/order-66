@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="wrapper">
    <div class="row">
        <h1 class="title"><span class="colored">Wel</span>come</h1>
    </div>

    <div class="row">
        <h3 class="subtitle">We offer you homemade and tasty sandwiches.</h3>
    </div>

    <div class="row">
        <p>
            If you are searching for customized and homemade sandwiches,
            then you are right here. We offer a extensive choice of toppings
            and our sandwiches can be up to 66cm long.
        </p>
    </div>

    <div class="row">
        <div class="content">
            <p>
                The sandwiches are specialized on Star Wars characters and star ships
                and are to every time customizable. The products are self made and we
                watch great importance to the environment.
            </p>

            <p>
                You can order your own customized sandwich from home and pick it up or
                we'll send your order within 30 minutes to your home.
            </p>

            <p>
                Thanks our advance contact service we are able to communicate in multiple languages.
                If you have any questions, we'll be pleased to answer them of sending us an email under <strong>contact@oder66.com</strong>.
            </p>

            <p>Finally interested in our sandwiches? then</p>
            <a class="order-link" href="/order">Order now</a>
        </div>
        <img class="image" src="/assets/img/sandwich.jpg" alt="Sandwich">
    </div>
</div>
@endsection
