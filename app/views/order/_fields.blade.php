{{-- Shared bread / length / toppings fields. Expects $breads, $lengths, $categories and optionally $order. --}}
@php
    $selectedToppings = isset($order) ? $order->toppings->pluck('id')->all() : [];
@endphp

@isset($error)
    <div class="alert-box">
        <p class="alert-message">{{ $error }}</p>
    </div>
@endisset

<div class="form-row">
    <select class="input select" name="bread" aria-label="Bread" required>
        <option value="" @selected(!isset($order)) disabled hidden>Select bread</option>
        @foreach ($breads as $bread)
            <option class="option" value="{{ $bread->id }}" @selected(isset($order) && $order->bread_id == $bread->id)>{{ $bread->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-row">
    <select class="input" name="length" aria-label="Length" required>
        <option value="" @selected(!isset($order)) disabled hidden>Select length</option>
        @foreach ($lengths as $length)
            <option class="option" value="{{ $length->id }}" @selected(isset($order) && $order->length_id == $length->id)>{{ $length->cm }} cm</option>
        @endforeach
    </select>
</div>

<div class="form-row">
    <fieldset class="input">
        @foreach ($categories as $category)
            <span class="option categorie">{{ $category->name }}</span>
            @foreach ($category->toppings as $topping)
                <label class="option">
                    <input class="checkbox" name="toppings[]" value="{{ $topping->id }}" type="checkbox" @checked(in_array($topping->id, $selectedToppings))>
                    {{ $topping->name }}
                    <i class="bx bx-check"></i>
                </label>
            @endforeach
        @endforeach
    </fieldset>
</div>
