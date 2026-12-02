@extends('layouts.app')
@section('title', 'Pioneerlane')
@section('meta_description', 'Inventory Audit at Pioneerlane is how a Amsterdam shop opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Amsterdam · Retail</p>
<h1>Inventory Audit</h1>
<p>Inventory Audit at Pioneerlane is how a Amsterdam shop opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneerlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneerlane keeps</h2>
<p class="lede">These six books are the operating record for Inventory Audit. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Inventory Audit</h3><p>SKU, Bin, On hand, Reorder at</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Inventory Audit</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerlane</h3><p>Money record, Payer, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Person, Role title, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Inventory Audit</h3><p>Supplier, Item, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerlane</h3><p>Entry, Happened, Witness, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneerlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@inventory-audit.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@inventory-audit.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
