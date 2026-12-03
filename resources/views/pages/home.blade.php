@extends('layouts.app')
@section('title', 'Nimbusgate')
@section('meta_description', 'Nimbusgate in Bangkok: For professional services in Bangkok, Nimbusgate uses Professional Event Planner instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Professional services</p>
<h1>Professional Event Planner</h1>
<p>Nimbusgate in Bangkok: For professional services in Bangkok, Nimbusgate uses Professional Event Planner instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Nimbusgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Nimbusgate keeps</h2>
<p class="lede">These six books are the operating record for Professional Event Planner. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Event Planner</h3><p>Matter, Opened, Hours, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Event Planner</h3><p>Account, Contact, Reference, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Nimbusgate</h3><p>Payer, Issued, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Role title, Shift, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Event Planner</h3><p>Item, Supplier SKU, Last cost, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Nimbusgate</h3><p>Witness, Cost impact, Happened, Time</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Nimbusgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-event-planner.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-event-planner.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
