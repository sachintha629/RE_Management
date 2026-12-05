@extends('layouts.app')

@section('title', 'Edit Listing — ' . $property->title)

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="page-hero-card">
            <div>
                <span class="badge badge-forest" style="background:rgba(255,255,255,0.14); margin-bottom:10px;">Update Advertisement</span>
                <h1>Edit Property Listing</h1>
                <p>Updating <strong>{{ $property->title }}</strong> &bull; Reference CN-{{ str_pad((string) $property->id, 4, '0', STR_PAD_LEFT) }}</p>
            </div>
            <a href="{{ route('properties.show', $property) }}" class="btn btn-outline" style="background:rgba(255,255,255,0.1); color:#fff; border-color:rgba(255,255,255,0.25);">
                &larr; Back to Listing
            </a>
        </div>
    </div>
</section>

<div class="container">
    <div class="form-shell">
        <form method="POST" action="{{ route('properties.update', $property) }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            @include('properties._form', ['property' => $property])
        </form>
    </div>
</div>
@endsection
