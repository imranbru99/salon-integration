@extends('layouts.app')
@section('title', 'Velvetloft')
@section('meta_description', 'In Istanbul, Velvetloft runs Salon Integration as the daily book of the salon, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Salon and wellness</p>
<h1>Salon Integration</h1>
<p>In Istanbul, Velvetloft runs Salon Integration as the daily book of the salon, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Velvetloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Velvetloft keeps</h2>
<p class="lede">These six books are the operating record for Salon Integration. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Integration</h3><p>Service, Stylist, Retail added, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Integration</h3><p>Account, Contact, Opened, Location</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Velvetloft</h3><p>Payer, Net, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Role title, Phone, Station, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Integration</h3><p>Item, Lead days, Preferred, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Velvetloft</h3><p>Witness, File reference, Cost impact, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Velvetloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@salon-integration.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@salon-integration.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
