@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Biochemcrest offers Biochemistry Skills Diagnostic, Enzyme Kinetics Coaching, Scientific Writing Block, Civic Center Blvd Lab, Biochemistry Research Cohort, and Faculty Mentor Progress Review across Philadelphia, University City, Center City, Fishtown & Greater Philadelphia.</p>
        <div class="grid-3">
            @foreach([
                ['biochemistry-skills-diagnostic','Biochemistry Skills Diagnostic','https://images.unsplash.com/photo-1576086218324-48aa69402f6a?auto=format&fit=crop&w=1600&q=80'],
                ['enzyme-kinetics-coaching','Enzyme Kinetics Coaching','https://images.unsplash.com/photo-1582719471384-caf2575b8238?auto=format&fit=crop&w=1600&q=80'],
                ['scientific-writing-block','Scientific Writing Block','https://images.unsplash.com/photo-1532187866686-4aed9c4700b5?auto=format&fit=crop&w=1600&q=80'],
                ['civic-center-blvd-lab','Civic Center Blvd Lab','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['biochemistry-research-cohort','Biochemistry Research Cohort','https://images.unsplash.com/photo-1516321498417-b88ed373cc6b?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-mentor-progress-review','Faculty Mentor Progress Review','https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1600&q=80'],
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
