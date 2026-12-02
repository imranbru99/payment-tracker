@extends('layouts.app')

@section('title', 'Paidlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Medellin</p>
        <h1>Paidlog</h1>
        <p>Paidlog records a payment received: who, how much, the method, and the date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Payments</a>
        </div>
        <ul><li><strong>Payer</strong> — stored on each Payment Tracker record.</li><li><strong>Amount</strong> — stored on each Payment Tracker record.</li><li><strong>Method</strong> — stored on each Payment Tracker record.</li><li><strong>Paid</strong> — stored on each Payment Tracker record.</li></ul>
    </div>
</section>
@endsection
