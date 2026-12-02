@extends('layouts.app')
@section('title', 'Cleardesk')
@section('meta_description', 'Tax Tracker Food at Cleardesk is how a Accra kitchen opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Accra · Restaurant</p>
<h1>Tax Tracker Food</h1>
<p>Tax Tracker Food at Cleardesk is how a Accra kitchen opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cleardesk</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cleardesk keeps</h2>
<p class="lede">These six books are the operating record for Tax Tracker Food. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Tax Tracker Food</h3><p>Ticket, Table, Covers, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Tax Tracker Food</h3><p>Guest, Favourite dish, Usual covers, Account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cleardesk</h3><p>Money record, Net, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Accra</h3><p>Person, Phone, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Tax Tracker Food</h3><p>Supplier, Lead days, Next delivery, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cleardesk</h3><p>Entry, Follow up, Minutes, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cleardesk Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@tax-tracker-food.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@tax-tracker-food.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
