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

        return back()->with('success', 'Thanks! Glintbay will follow up within one business day.');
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
            'express-detail' => [
                'title' => 'Express Detail',
                'summary' => 'Wash, clay-ready rinse, and interior wipe-down for weekly keepers.',
                'body' => 'Glintbay stages an express lane with timed slots so daily drivers leave clean without a full correction day.',
                'image' => 'https://images.unsplash.com/photo-1601362840469-51e4d8d58785?auto=format&fit=crop&w=1600&q=80',
            ],
            'full-detail' => [
                'title' => 'Full Detail',
                'summary' => 'Exterior decontam, polish, and deep interior clean with photo notes.',
                'body' => 'Full details include product lists and before/after photos stored on the job record.',
                'image' => 'https://images.unsplash.com/photo-1520340357439-bb0c15f49f6b?auto=format&fit=crop&w=1600&q=80',
            ],
            'paint-correction' => [
                'title' => 'Paint Correction',
                'summary' => 'Multi-stage polish plans matched to clearcoat condition.',
                'body' => 'We map defects, choose pad/compound pairs, and stop when gloss goals are met — not when the clock runs out.',
                'image' => 'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'ceramic-prep' => [
                'title' => 'Ceramic Prep',
                'summary' => 'Panel prep and coating install with cure windows documented.',
                'body' => 'Ceramic jobs reserve cure time and aftercare notes so owners know when to wash again.',
                'image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80',
            ],
            'interior-restore' => [
                'title' => 'Interior Restore',
                'summary' => 'Extraction, leather care, and odor treatment with product lot notes.',
                'body' => 'Interior restores log chemical lots and dry times so fleet managers can audit what was used.',
                'image' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=1600&q=80',
            ],
            'fleet-wash-day' => [
                'title' => 'Fleet Wash Day',
                'summary' => 'Scheduled multi-vehicle wash blocks for local fleets.',
                'body' => 'Fleet days batch vehicles on one appointment with per-unit invoices and bay assignments.',
                'image' => 'https://images.unsplash.com/photo-1485291571150-772bcfc10da5?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
