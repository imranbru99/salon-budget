@extends('layouts.app')
@section('title', 'Orchardfield')
@section('meta_description', 'Orchardfield keeps Salon Budget on one screen so a salon and wellness team in Dhaka can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dhaka · Salon and wellness</p>
<h1>Salon Budget</h1>
<p>Orchardfield keeps Salon Budget on one screen so a salon and wellness team in Dhaka can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Orchardfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Orchardfield keeps</h2>
<p class="lede">These six books are the operating record for Salon Budget. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Budget</h3><p>Service, Stylist, Price, Budget name</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Budget</h3><p>Account, Contact, Owner, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardfield</h3><p>Payer, Due, Tax, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Role title, Hourly rate, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Budget</h3><p>Item, Last cost, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardfield</h3><p>Location, Closed, Severity, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Orchardfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@salon-budget.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@salon-budget.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
