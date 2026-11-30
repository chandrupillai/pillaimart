@extends('layouts.app')
@section('title', 'Privacy Policy')
@section('content')
<div class="page-head"><div class="container"><h1>Privacy Policy</h1><p>Last updated: {{ date('F j, Y') }}</p></div></div>
<section>
    <div class="container legal">
        <p>At Pillai Mart, we respect your privacy. This policy explains how we collect, use and protect your information.</p>

        <h2>1. Information We Collect</h2>
        <ul>
            <li>Name, phone number, email and delivery address</li>
            <li>Order history and preferences</li>
            <li>Device and usage information</li>
        </ul>

        <h2>2. How We Use It</h2>
        <ul>
            <li>To process and deliver your orders</li>
            <li>To contact you about your orders</li>
            <li>To improve our products and services</li>
        </ul>

        <h2>3. Sharing</h2>
        <p>We do not sell your data. We share it only with delivery and payment partners needed to complete your order, or when required by law.</p>

        <h2>4. Data Security</h2>
        <p>We use reasonable safeguards to protect your information from unauthorized access.</p>

        <h2>5. Your Rights</h2>
        <p>You may request to view, correct or delete your personal data at any time.</p>

        <h2>6. Contact</h2>
        <p>For privacy questions, contact us at <b>support@pillaimart.com</b>.</p>
    </div>
</section>
@endsection
