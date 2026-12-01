@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Nlsiuridge offers Legal Research Skills Diagnostic, Empirical Law Coaching, Case Law Review Block, Nagarbhavi Lab Studio, Graduate Legal Research Cohort, and Faculty Advisor Progress Review across Bengaluru, Nagarbhavi, Mysuru Road, Yelahanka & Greater Karnataka.</p>
        <div class="grid-3">
            @foreach([
                ['legal-research-skills-diagnostic','Legal Research Skills Diagnostic','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
                ['empirical-law-coaching','Empirical Law Coaching','https://images.unsplash.com/photo-1567427017940-514a48278001?auto=format&fit=crop&w=1600&q=80'],
                ['case-law-review-block','Case Law Review Block','https://images.unsplash.com/photo-1577966543297-9c5a3d0a5c0e?auto=format&fit=crop&w=1600&q=80'],
                ['nagarbhavi-lab-studio','Nagarbhavi Lab Studio','https://images.unsplash.com/photo-1560868782122-28d2b8a9f1e1?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-legal-research-cohort','Graduate Legal Research Cohort','https://images.unsplash.com/photo-1556761175-5973dc3718d1?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-advisor-progress-review','Faculty Advisor Progress Review','https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=80'],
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
