@extends('layouts.app')

@section('title', 'Publish New Listing — CeylonNest Real Estate')

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="page-hero-card">
            <div>
                <span class="badge badge-forest" style="background:rgba(255,255,255,0.14); margin-bottom:10px;">New Advertisement</span>
                <h1>Publish a Real Estate Listing</h1>
                <p>Your advertisement will be automatically associated with your account (<strong>{{ auth()->user()->name }}</strong>) and visible to all registered members.</p>
            </div>
            <a href="{{ route('properties.my') }}" class="btn btn-outline" style="background:rgba(255,255,255,0.1); color:#fff; border-color:rgba(255,255,255,0.25);">
                View My Listings
            </a>
        </div>
    </div>
</section>

<div class="container">
    <div class="form-shell">
        <form method="POST" action="{{ route('properties.store') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @include('properties._form')
        </form>
    </div>
</div>
@endsection
