@extends('layouts.app')

@section('title', 'Frostbough Tree Farm')
@section('meta_description', 'Choose-and-cut Fraser firs, pre-cut lots, and wagon rides in Banner Elk — field inventory, baling, and holiday appointments tracked from first visit to invoice.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Frostbough<br>Tree Farm</h1>
        <p>Choose-and-cut Fraser firs, pre-cut lots, and wagon rides in Banner Elk — field inventory, baling, and holiday appointments tracked from first visit to invoice.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a cut day</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View tree experiences</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Frostbough offers choose-and-cut firs, pre-cut lots, wagon rides, baling & loading, wreath add-ons, and wholesale tree sales across the North Carolina High Country.</p>
        <div class="grid-3">
            @foreach([
                ['choose-and-cut','Choose & Cut','Tagged fir fields with saws and height bands.','https://images.unsplash.com/photo-1512386233331-f023884a92db?auto=format&fit=crop&w=1600&q=80'],
                ['wagon-ride','Wagon Ride','Weekend loops to the upper stands.','https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=1600&q=80'],
                ['pre-cut-lot','Pre-Cut Lot','Fresh staged trees for quick pickup.','https://images.unsplash.com/photo-1482514194978-15c8c9594585?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why families return to Frostbough</h2>
        <p class="lede">High Country growers who tag fields honestly, keep saws sharp, and baling lines moving when the lot fills.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Tagged fields</h3>
                <p>Height bands and species tags so you are not guessing in the cold.</p>
            </div>
            <div class="panel">
                <h3>Wagon + baling sync</h3>
                <p>Rides, netting, and pickup windows live on the same visit record.</p>
            </div>
            <div class="panel">
                <h3>ERP-run season</h3>
                <p>Pre-cut wholesale and choose-and-cut capacity stay visible for staff.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Frostbough ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>16</strong> Open reservations</div>
                    <div class="metric"><strong>$96k</strong> Season pipeline</div>
                    <div class="metric"><strong>1.2k</strong> Trees tagged</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
