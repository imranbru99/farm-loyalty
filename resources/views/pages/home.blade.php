@extends('layouts.app')
@section('title', 'Quarrypost')
@section('meta_description', 'Quarrypost\'s Farm Loyalty is the agriculture record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Agriculture</p>
<h1>Farm Loyalty</h1>
<p>Quarrypost\'s Farm Loyalty is the agriculture record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarrypost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarrypost keeps</h2>
<p class="lede">These six books are the operating record for Farm Loyalty. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Loyalty</h3><p>Member code, Points, Joined, Field note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Loyalty</h3><p>Account, Contact, Account note, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarrypost</h3><p>Money record, Issued, Tax, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Person, Shift, Active, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Loyalty</h3><p>Supplier, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarrypost</h3><p>Entry, Owner, Location, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarrypost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-loyalty.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-loyalty.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
