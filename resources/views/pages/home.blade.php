@extends('layouts.app')

@section('title', 'Refundlane Capital')
@section('meta_description', 'Atlanta tax refund advances with fee disclosures upfront — applications, IRS status checks, and payoff notes live on one ERP card instead of scattered texts.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Refundlane<br>Capital</h1>
        <p>Atlanta tax refund advances with fee disclosures upfront — applications, IRS status checks, and payoff notes live on one ERP card instead of scattered texts.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a refund advance consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View advance products</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Refundlane Capital offers refund advance consults, RAL product desks, refund anticipation checkouts, IRS status monitoring, tax-season appointment blocks, and document readiness kits across metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['advance-consult','Advance Consult','Fee estimates before you apply.','https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1600&q=80'],
                ['refund-advance-ral','Refund Advance (RAL)','Disclosed fees and funding windows.','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80'],
                ['irs-status-monitor','IRS Status Monitor','Acknowledgements on the same file.','https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Atlanta clients choose Refundlane</h2>
        <p class="lede">A seasonal lending desk that treats eligibility, fee clarity, and refund tracking as one pipeline — not a lobby pitch and a black box.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Fee-first quotes</h3>
                <p>Advance estimates show fees and net funding before you sign.</p>
            </div>
            <div class="panel">
                <h3>Status on the file</h3>
                <p>IRS acknowledgements and funding dates attach to the same application.</p>
            </div>
            <div class="panel">
                <h3>ERP-run season</h3>
                <p>Appointments, kits, and invoices stay visible when volume spikes.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Refundlane ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>86</strong> Open advances</div>
                    <div class="metric"><strong>$412k</strong> Funded YTD</div>
                    <div class="metric"><strong>24</strong> Consults due</div>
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
