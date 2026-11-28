@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Refundlane Capital offers refund advance consults, RAL product desks, refund anticipation checkouts, IRS status monitoring, tax-season appointment blocks, and document readiness kits across metro Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['advance-consult','Advance Consult','https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1600&q=80'],
                ['refund-advance-ral','Refund Advance (RAL)','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80'],
                ['refund-anticipation-checkout','Refund Anticipation Checkout','https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1600&q=80'],
                ['irs-status-monitor','IRS Status Monitor','https://images.unsplash.com/photo-1579621970563-eb6bf4e8bd3b?auto=format&fit=crop&w=1600&q=80'],
                ['document-readiness','Document Readiness Kit','https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1600&q=80'],
                ['tax-season-desk','Tax-Season Desk','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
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
