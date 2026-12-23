<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoPage;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public const PAGES = [
        'home' => 'Home',
        'pricing' => 'Pricing',
        'blog' => 'Blog',
    ];

    public function index(Request $request)
    {
        $page = array_key_exists((string) $request->query('page'), self::PAGES) ? $request->query('page') : 'home';
        $seo = SeoPage::firstOrNew(['page' => $page]);
        return view('admin.seo', ['pages' => self::PAGES, 'page' => $page, 'seo' => $seo]);
    }

    public function update(Request $request, string $page)
    {
        abort_unless(array_key_exists($page, self::PAGES), 404);
        $d = $request->validate([
            'meta_title' => ['nullable', 'string', 'max:120'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'og_image' => ['nullable', 'string', 'max:500'],
        ]);
        SeoPage::updateOrCreate(['page' => $page], $d);
        return back()->with('status', 'SEO settings saved.');
    }

    public function destroy(string $page)
    {
        abort_unless(array_key_exists($page, self::PAGES), 404);
        SeoPage::where('page', $page)->delete();
        return back()->with('status', 'SEO settings reset to site defaults.');
    }
}
