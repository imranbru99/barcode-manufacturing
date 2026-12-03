@extends('layouts.app')
@section('title', 'Goldenhouse')
@section('meta_description', 'Open Goldenhouse when the plant in Osaka needs Barcode Manufacturing handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Osaka · Manufacturing</p>
<h1>Barcode Manufacturing</h1>
<p>Open Goldenhouse when the plant in Osaka needs Barcode Manufacturing handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Goldenhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Goldenhouse keeps</h2>
<p class="lede">These six books are the operating record for Barcode Manufacturing. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Barcode Manufacturing</h3><p>Barcode, Symbology, Labels, Machine</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Barcode Manufacturing</h3><p>Account, Contact, City, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Goldenhouse</h3><p>Payer, Issued, Due, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Osaka</h3><p>Role title, Shift, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Barcode Manufacturing</h3><p>Item, Supplier SKU, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Goldenhouse</h3><p>File reference, Visible to the team, Next step, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Goldenhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@barcode-manufacturing.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@barcode-manufacturing.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
