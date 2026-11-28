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

        return back()->with('success', 'Thanks! Frostbough will follow up within one business day.');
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
            'choose-and-cut' => [
                'title' => 'Choose & Cut',
                'summary' => 'Tagged Fraser and Canaan fields with saws and height guidance.',
                'body' => 'Families walk tagged rows, pick by height band, and cut with farm saws while staff keep baling lines moving.',
                'image' => 'https://images.unsplash.com/photo-1512386233331-f023884a92db?auto=format&fit=crop&w=1600&q=80',
            ],
            'pre-cut-lot' => [
                'title' => 'Pre-Cut Lot',
                'summary' => 'Fresh pre-cuts staged for quick pickup when time is short.',
                'body' => 'Pre-cut lots refresh daily in season so guests who skip the hike still leave with a fresh fir.',
                'image' => 'https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=1600&q=80',
            ],
            'wagon-ride' => [
                'title' => 'Wagon Ride',
                'summary' => 'Scheduled wagon loops to upper fields on peak weekends.',
                'body' => 'Wagon slots attach to visit reservations so boarding stays orderly when the lot is full.',
                'image' => 'https://images.unsplash.com/photo-1482514194978-15c8c9594585?auto=format&fit=crop&w=1600&q=80',
            ],
            'baling-load' => [
                'title' => 'Baling & Load',
                'summary' => 'Netting, shaking, and vehicle loading help at the barn.',
                'body' => 'We bale and load with care notes for roof racks and truck beds so trees survive the mountain drive.',
                'image' => 'https://images.unsplash.com/photo-1576919228236-a097c6a1ecf0?auto=format&fit=crop&w=1600&q=80',
            ],
            'wreath-addon' => [
                'title' => 'Wreath Add-On',
                'summary' => 'Fresh wreaths and door swags built from farm greens.',
                'body' => 'Wreath add-ons are inventory-tracked so popular sizes do not oversell on peak Saturdays.',
                'image' => 'https://images.unsplash.com/photo-1606914469633-bd39206ea739?auto=format&fit=crop&w=1600&q=80',
            ],
            'wholesale-trees' => [
                'title' => 'Wholesale Trees',
                'summary' => 'Lot sales for lots, churches, and retailers by appointment.',
                'body' => 'Wholesale buyers get height mixes and baling specs documented on the order before haul day.',
                'image' => 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
