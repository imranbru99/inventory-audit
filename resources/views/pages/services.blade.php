@extends('layouts.app')
@section('title', 'Inventory Audit')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Inventory Audit at Pioneerlane is how a Amsterdam shop opens the day: who is booked, what is owed, and what is running low.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Inventory Audit</h3><p>SKU, Bin, On hand, Reorder at</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Inventory Audit</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerlane</h3><p>Money record, Payer, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Amsterdam</h3><p>Person, Role title, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Inventory Audit</h3><p>Supplier, Item, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerlane</h3><p>Entry, Happened, Witness, Minutes</p></div></a></div>
</div></section>
@endsection
