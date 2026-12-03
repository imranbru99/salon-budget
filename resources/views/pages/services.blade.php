@extends('layouts.app')
@section('title', 'Salon Budget')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Orchardfield keeps Salon Budget on one screen so a salon and wellness team in Dhaka can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Budget</h3><p>Service, Stylist, Price, Budget name</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Budget</h3><p>Account, Contact, Owner, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardfield</h3><p>Payer, Due, Tax, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Role title, Hourly rate, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Budget</h3><p>Item, Last cost, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardfield</h3><p>Location, Closed, Severity, Cost impact</p></div></a></div>
</div></section>
@endsection
