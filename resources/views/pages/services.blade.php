@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Glintbay offers express washes, full details, paint correction, ceramic prep, interior restoration, and fleet wash packages across metro San Diego.</p>
        <div class="grid-3">
            @foreach([
                ['express-detail','Express Detail','https://images.unsplash.com/photo-1601362840469-51e4d8d58785?auto=format&fit=crop&w=1600&q=80'],
                ['full-detail','Full Detail','https://images.unsplash.com/photo-1520340357439-bb0c15f49f6b?auto=format&fit=crop&w=1600&q=80'],
                ['paint-correction','Paint Correction','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80'],
                ['ceramic-prep','Ceramic Prep','https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80'],
                ['interior-restore','Interior Restore','https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1600&q=80'],
                ['fleet-wash-day','Fleet Wash Day','https://images.unsplash.com/photo-1485291571150-772bcfc10da5?auto=format&fit=crop&w=1600&q=80'],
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
