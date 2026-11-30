@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">PortalGrid centers on Domain Name Generator: workspace, batch queue, presets, exports, analytics, and guided support.</p>
        <div class="grid-3">
            @foreach([
                ['domain-name-generator-workspace','Domain Name Generator Workspace','https://images.unsplash.com/photo-1498050100216-a7fbfcfd8c1e?auto=format&fit=crop&w=1200&q=80'],
                ['domain-name-generator-batch','Batch Queue','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1200&q=80'],
                ['domain-name-generator-presets','Presets Library','https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1200&q=80'],
                ['domain-name-generator-export','Export Center','https://images.unsplash.com/photo-1498050100216-a7fbfcfd8c1e?auto=format&fit=crop&w=1600&q=80'],
                ['domain-name-generator-analytics','Usage Analytics','https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?auto=format&fit=crop&w=1400&q=80'],
                ['domain-name-generator-support','Guided Support','https://images.unsplash.com/photo-1517245386807-bb43f82c933d?auto=format&fit=crop&w=1400&q=80'],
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
