@extends('layouts.app')
@section('title', 'About Us')
@section('content')
<div class="page-head"><div class="container"><h1>About Us</h1><p>A quality product at a smart price</p></div></div>

<section>
    <div class="container two">
        <img src="{{ asset('images/logo.jpeg') }}" alt="Pillai Mart">
        <div>
            <h2>Who We <span class="accent">Are</span></h2>
            <p>Pillai Mart is an online store for groceries and vegetables. We bring fresh, quality products from trusted sources straight to your home at fair prices.</p>
            <p style="margin-top:12px">Our goal is simple: save your time, respect your budget, and never compromise on freshness.</p>
        </div>
    </div>
</section>

<section class="alt">
    <div class="container center">
        <h2>Our Values</h2>
        <div class="grid g3">
            <div class="card"><div class="ico">🌱</div><h3>Freshness</h3><p>Sourced daily for best taste and nutrition.</p></div>
            <div class="card"><div class="ico">🤝</div><h3>Trust</h3><p>Honest pricing and reliable service.</p></div>
            <div class="card"><div class="ico">🚀</div><h3>Convenience</h3><p>Easy ordering and quick delivery.</p></div>
        </div>
    </div>
</section>

<section class="band">
    <div class="container stats">
        <div><b>500+</b>Products</div><div><b>1K+</b>Happy Customers</div>
        <div><b>30 min</b>Fast Delivery</div><div><b>100%</b>Quality Check</div>
    </div>
</section>
@endsection
