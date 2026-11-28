<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Refundlane will follow up within one business day — sooner during peak tax season.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'advance-consult' => [
                'title' => 'Advance Consult',
                'summary' => 'Eligibility walkthrough with fee estimates before you apply.',
                'body' => 'Refundlane reviews W-2 timing, prior refunds, and fee scenarios so Atlanta clients know net funding before committing.',
                'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1600&q=80',
            ],
            'refund-advance-ral' => [
                'title' => 'Refund Advance (RAL)',
                'summary' => 'Seasonal refund advance products with disclosed fees and funding windows.',
                'body' => 'RAL files store bank details, acknowledgements, and payoff notes on one job card.',
                'image' => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1600&q=80',
            ],
            'refund-anticipation-checkout' => [
                'title' => 'Refund Anticipation Checkout',
                'summary' => 'Checkout desks for anticipation products with same-day status notes.',
                'body' => 'RAC checkouts track document completion so nothing stalls overnight.',
                'image' => 'https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1600&q=80',
            ],
            'irs-status-monitor' => [
                'title' => 'IRS Status Monitor',
                'summary' => 'Acknowledgement and refund-status checks attached to the advance file.',
                'body' => 'Status monitors log codes and dates so clients are not guessing from generic IRS pages.',
                'image' => 'https://images.unsplash.com/photo-1579621970563-eb6bf4e8bd3b?auto=format&fit=crop&w=1600&q=80',
            ],
            'document-readiness' => [
                'title' => 'Document Readiness Kit',
                'summary' => 'Checklists for IDs, W-2s, and bank letters before funding.',
                'body' => 'Kits reduce rework when tax season volume peaks.',
                'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1600&q=80',
            ],
            'tax-season-desk' => [
                'title' => 'Tax-Season Desk',
                'summary' => 'High-volume appointment blocks with advisor assignment.',
                'body' => 'Season desks keep consults and funding follow-ups on a shared calendar.',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
