@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tourismwell offers Hospitality Skills Diagnostic, Revenue & Yield Coaching, Destination Literacy Block, Catalunya Square Field Lab, Tourism Scholar Cohort, and Program Director Progress Review across Barcelona, Eixample, Gothic Quarter, Gràcia & Catalonia.</p>
        <div class="grid-3">
            @foreach([
                ['hospitality-skills-diagnostic','Hospitality Skills Diagnostic','https://images.unsplash.com/photo-1527636326174-fc92e765b338?auto=format&fit=crop&w=1600&q=80'],
                ['revenue-yield-coaching','Revenue & Yield Coaching','https://images.unsplash.com/photo-1488646953462-829378834213?auto=format&fit=crop&w=1600&q=80'],
                ['destination-literacy-block','Destination Literacy Block','https://images.unsplash.com/photo-1469854529626-951e9b6232f9?auto=format&fit=crop&w=1600&q=80'],
                ['catalunya-square-field-lab','Catalunya Square Field Lab','https://images.unsplash.com/photo-1501785884386-274ca0fe1a9a?auto=format&fit=crop&w=1600&q=80'],
                ['tourism-scholar-cohort','Tourism Scholar Cohort','https://images.unsplash.com/photo-1520250497594-911c747d6a04?auto=format&fit=crop&w=1600&q=80'],
                ['program-director-progress-review','Program Director Progress Review','https://images.unsplash.com/photo-151648363097aba82da837d15?auto=format&fit=crop&w=1600&q=80'],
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
