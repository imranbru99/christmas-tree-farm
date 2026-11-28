@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Frostbough offers choose-and-cut firs, pre-cut lots, wagon rides, baling & loading, wreath add-ons, and wholesale tree sales across the North Carolina High Country.</p>
        <div class="grid-3">
            @foreach([
                ['choose-and-cut','Choose & Cut','https://images.unsplash.com/photo-1512386233331-f023884a92db?auto=format&fit=crop&w=1600&q=80'],
                ['pre-cut-lot','Pre-Cut Lot','https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=1600&q=80'],
                ['wagon-ride','Wagon Ride','https://images.unsplash.com/photo-1482514194978-15c8c9594585?auto=format&fit=crop&w=1600&q=80'],
                ['baling-load','Baling & Load','https://images.unsplash.com/photo-1576919228236-a097c6a1ecf0?auto=format&fit=crop&w=1600&q=80'],
                ['wreath-addon','Wreath Add-On','https://images.unsplash.com/photo-1606914469633-bd39206ea739?auto=format&fit=crop&w=1600&q=80'],
                ['wholesale-trees','Wholesale Trees','https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?auto=format&fit=crop&w=1600&q=80'],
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
