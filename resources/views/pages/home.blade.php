@extends('layouts.app')
@section('title', 'Kindredroom')
@section('meta_description', 'For education in Mexico City, Kindredroom uses Education Form Builder instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Mexico City · Education</p>
<h1>Education Form Builder</h1>
<p>For education in Mexico City, Kindredroom uses Education Form Builder instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Kindredroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Kindredroom keeps</h2>
<p class="lede">These six books are the operating record for Education Form Builder. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Education Form Builder</h3><p>Learner code, Course, Session date, Class note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Education Form Builder</h3><p>Learner, Guardian, Attendance, Active</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindredroom</h3><p>Currency, Late fee, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mexico City</h3><p>Station, Skill, Overtime ok, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Education Form Builder</h3><p>Supplier contact, Minimum order, Ships from, Currency</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindredroom</h3><p>Owner, Severity, Witness, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Kindredroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@education-form-builder.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@education-form-builder.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
