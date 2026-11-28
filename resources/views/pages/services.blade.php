@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Cragline offers climbing rentals, paddle kits, trail packages, intro clinics, guided half-days, and retail essentials across Central Oregon.</p>
        <div class="grid-3">
            @foreach([
                ['climbing-rental','Climbing Rental','https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1600&q=80'],
                ['paddle-kit','Paddle Kit','https://images.unsplash.com/photo-1522163182402-834f871fd851?auto=format&fit=crop&w=1600&q=80'],
                ['trail-package','Trail Package','https://images.unsplash.com/photo-1493246507267-6c2c395dc518?auto=format&fit=crop&w=1600&q=80'],
                ['intro-clinic','Intro Clinic','https://images.unsplash.com/photo-1472745942893-4b9f730c7668?auto=format&fit=crop&w=1600&q=80'],
                ['guided-half-day','Guided Half-Day','https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=1600&q=80'],
                ['retail-essentials','Retail Essentials','https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
