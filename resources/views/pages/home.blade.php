@extends('layouts.app')

@section('title', 'Glintbay Auto Detail')
@section('meta_description', 'San Diego detailing for ceramic prep, interior deep cleans, and fleet wash days — every bay slot, pad, and invoice tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Glintbay<br>Auto Detail</h1>
        <p>San Diego detailing for ceramic prep, interior deep cleans, and fleet wash days — every bay slot, pad, and invoice tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a detail bay</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse detailing packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Glintbay offers express washes, full details, paint correction, ceramic prep, interior restoration, and fleet wash packages across metro San Diego.</p>
        <div class="grid-3">
            @foreach([
                ['full-detail','Full Detail','Photo-documented polish and interior clean.','https://images.unsplash.com/photo-1601362840469-51e4d8d58785?auto=format&fit=crop&w=1600&q=80'],
                ['ceramic-prep','Ceramic Prep','Panel prep with cure windows noted.','https://images.unsplash.com/photo-1520340357439-bb0c15f49f6b?auto=format&fit=crop&w=1600&q=80'],
                ['fleet-wash-day','Fleet Wash Day','Multi-vehicle blocks for local fleets.','https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why San Diego drives to Glintbay</h2>
        <p class="lede">A detailing bay that treats paint correction stages, product lots, and pickup windows as one ops record — not sticky notes on a polish bottle.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Stage-true correction</h3>
                <p>We photograph defects and map polish stages before ceramic goes on.</p>
            </div>
            <div class="panel">
                <h3>Interior that lasts</h3>
                <p>Extraction and protection products logged by lot for repeat clients.</p>
            </div>
            <div class="panel">
                <h3>ERP-run bays</h3>
                <p>Appointments, pad stock, and invoices share one job file.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Glintbay ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>26</strong> Open bays</div>
                    <div class="metric"><strong>$38k</strong> Pipeline</div>
                    <div class="metric"><strong>84</strong> Pad kits</div>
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
