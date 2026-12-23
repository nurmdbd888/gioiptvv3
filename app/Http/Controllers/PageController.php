<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Order;
use App\Models\SeoPage;
use App\Support\Pricing;
use App\Support\Settings;
use Illuminate\Http\Request;

class PageController extends Controller
{
    protected function seo(string $page, string $title, string $description): array
    {
        $s = SeoPage::where('page', $page)->first();
        return [
            'title' => $s?->meta_title ?: $title,
            'description' => $s?->meta_description ?: $description,
            'keywords' => $s?->meta_keywords ?: Settings::get('default_meta_keywords'),
            'og_image' => $s?->og_image ?: Settings::get('default_og_image'),
        ];
    }

    public function home()
    {
        return view('home', [
            'seo' => $this->seo('home', 'GIO IPTV - Television reimagined', 'Premium IPTV with 10,000+ HD and 4K channels. Instant activation, 24/7 support.'),
            'pricing' => Pricing::config(),
            'hero' => [
                'eyebrow' => Settings::get('hero_eyebrow', '50,000+ subscribers streaming right now'),
                'title' => Settings::get('hero_title', 'Television reimagined.'),
                'subtitle' => Settings::get('hero_subtitle', '10,000+ channels in HD and 4K Ultra HD, delivered to every screen you own. Instantly.'),
                'primary_cta' => Settings::get('hero_primary_cta', 'View plans & pricing'),
                'secondary_cta' => Settings::get('hero_secondary_cta', 'Start free trial →'),
                'image' => Settings::get('hero_image'),
            ],
        ]);
    }

    public function pricing()
    {
        return view('pricing', [
            'seo' => $this->seo('pricing', 'Pricing - GIO IPTV', 'Choose your server quality, duration and number of devices.'),
            'pricing' => Pricing::config(),
        ]);
    }

    public function blog(Request $request)
    {
        $q = BlogPost::published()->latest('published_at');
        $cat = trim((string) $request->query('category'));
        if ($cat !== '') {
            $q->where('category', $cat);
        }
        $posts = $q->paginate(9)->withQueryString();
        $categories = BlogPost::published()->whereNotNull('category')->distinct()->pluck('category');

        $seo = $this->seo('blog', 'Blog - GIO IPTV', 'IPTV guides, setup tutorials and news.');
        if ($cat !== '') {
            $seo['title'] = $cat . ' IPTV guides - GIO IPTV';
            $seo['description'] = 'Read GIO IPTV ' . $cat . ' guides, setup tutorials and streaming tips.';
        }

        return view('blog.index', [
            'seo' => $seo,
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $cat,
        ]);
    }

    public function post(string $slug)
    {
        $post = BlogPost::published()->where('slug', $slug)->firstOrFail();
        $post->increment('views');
        $relatedQuery = BlogPost::published()->where('id', '!=', $post->id);
        if ($post->category) {
            $relatedQuery->where('category', $post->category);
        }
        $related = $relatedQuery->latest('published_at')->limit(3)->get();

        return view('blog.show', [
            'post' => $post,
            'related' => $related,
            'seo' => [
                'title' => $post->meta_title ?: $post->title,
                'description' => $post->meta_desc ?: $post->excerpt,
                'keywords' => $post->meta_keywords,
                'og_image' => $post->og_image ?: $post->cover_image,
                'type' => 'article',
            ],
        ]);
    }

    public function credentials(string $token)
    {
        $order = Order::with('plan', 'user')->where('share_token', $token)->firstOrFail();
        return view('credentials', ['order' => $order, 'seo' => ['title' => 'Your credentials', 'noindex' => true]]);
    }

    public function sitemap()
    {
        $urls = [
            ['loc' => url('/'), 'lastmod' => now()],
            ['loc' => url('/pricing'), 'lastmod' => now()],
            ['loc' => url('/blog'), 'lastmod' => now()],
        ];
        foreach (BlogPost::published()->get(['slug', 'updated_at']) as $p) {
            $urls[] = ['loc' => url('/blog/' . $p->slug), 'lastmod' => $p->updated_at];
        }
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $xml .= '<url><loc>' . e($u['loc']) . '</loc><lastmod>' . $u['lastmod']->toAtomString() . '</lastmod></url>';
        }
        $xml .= '</urlset>';
        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
