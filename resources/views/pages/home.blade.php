@extends('layouts.app')
@section('title', 'Home')
@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="badge">Fresh • Fast • Affordable</span>
            <h1>Fresh Groceries &amp; Vegetables at a <span class="accent">Smart Price</span></h1>
            <p>Order your daily needs online and get quality products delivered right to your doorstep.</p>
            <div class="btns">
                <a href="#categories" class="btn btn-orange">Shop Now</a>
                <a href="{{ route('about') }}" class="btn btn-outline">Know More</a>
            </div>
        </div>
        <div><img src="{{ asset('images/logo.jpeg') }}" alt="Pillai Mart delivery"></div>
    </div>
</section>

<section id="categories" class="alt">
    <div class="container center">
        <h2>Shop by <span class="accent">Category</span></h2>
        <p class="sub">Everything your kitchen needs, in one place.</p>
        <div class="grid g4">
            <div class="card"><div class="ico">🥬</div><h3>Vegetables</h3><p>Farm-fresh daily vegetables.</p></div>
            <div class="card"><div class="ico">🍎</div><h3>Fruits</h3><p>Seasonal and juicy fruits.</p></div>
            <div class="card"><div class="ico">🥛</div><h3>Dairy</h3><p>Milk, curd, butter and more.</p></div>
            <div class="card"><div class="ico">🌾</div><h3>Groceries</h3><p>Rice, dals, oil and staples.</p></div>
        </div>
    </div>
</section>

<section>
    <div class="container center">
        <h2>Why Choose <span class="accent">Pillai Mart</span>?</h2>
        <div class="grid g3">
            <div class="card"><div class="ico">⚡</div><h3>Fast Delivery</h3><p>Quick doorstep delivery so your food is always fresh.</p></div>
            <div class="card"><div class="ico">✅</div><h3>Quality Products</h3><p>Every item is checked before it reaches you.</p></div>
            <div class="card"><div class="ico">💰</div><h3>Smart Prices</h3><p>Best value for money, every single day.</p></div>
        </div>
    </div>
</section>

<section class="band">
    <div class="container center">
        <h2>How It Works</h2>
        <div class="grid g3">
            <div><div class="step">1</div><h3 style="color:#fff">Choose</h3><p class="sub">Browse and pick your items.</p></div>
            <div><div class="step">2</div><h3 style="color:#fff">Order</h3><p class="sub">Place your order in a few taps.</p></div>
            <div><div class="step">3</div><h3 style="color:#fff">Receive</h3><p class="sub">Get it delivered to your door.</p></div>
        </div>
    </div>
</section>

<section class="center">
    <div class="container">
        <h2>Ready to order fresh?</h2>
        <p class="sub" style="margin-bottom:24px">Start shopping with Pillai Mart today.</p>
        <a href="#categories" class="btn btn-orange">Start Shopping</a>
    </div>
</section>
@endsection
