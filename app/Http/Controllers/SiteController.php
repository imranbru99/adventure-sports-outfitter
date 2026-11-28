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

        return back()->with('success', 'Thanks! Cragline will follow up within one business day.');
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
            'climbing-rental' => [
                'title' => 'Climbing Rental',
                'summary' => 'Harness, shoes, and helmet kits with inspection notes.',
                'body' => 'Cragline climbing kits log last inspection and fit sizes so Bend climbers leave ready for Smith Rock.',
                'image' => 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=1600&q=80',
            ],
            'paddle-kit' => [
                'title' => 'Paddle Kit',
                'summary' => 'Kayak or SUP packages with PFD and route notes.',
                'body' => 'Paddle kits include river class guidance and return windows on the rental job.',
                'image' => 'https://images.unsplash.com/photo-1522163182402-834f871fd851?auto=format&fit=crop&w=1600&q=80',
            ],
            'trail-package' => [
                'title' => 'Trail Package',
                'summary' => 'Packs, poles, and shelter rentals for overnight approaches.',
                'body' => 'Trail packages track shelter condition and fuel canisters on one kit record.',
                'image' => 'https://images.unsplash.com/photo-1493246507267-6c2c395dc518?auto=format&fit=crop&w=1600&q=80',
            ],
            'intro-clinic' => [
                'title' => 'Intro Clinic',
                'summary' => 'Beginner sessions for climb or paddle fundamentals.',
                'body' => 'Clinics reserve instructor hours and gear sets so class size stays safe.',
                'image' => 'https://images.unsplash.com/photo-1472745942893-4b9f730c7668?auto=format&fit=crop&w=1600&q=80',
            ],
            'guided-half-day' => [
                'title' => 'Guided Half-Day',
                'summary' => 'Local routes with guide briefing and guest waivers.',
                'body' => 'Guided half-days store waiver status and route difficulty on the job.',
                'image' => 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=1600&q=80',
            ],
            'retail-essentials' => [
                'title' => 'Retail Essentials',
                'summary' => 'Chalk, layers, and repair odds for last-minute needs.',
                'body' => 'Retail SKUs sync with rental counter so popular sizes do not ghost mid-weekend.',
                'image' => 'https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
