<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class BlogController extends Controller
{
    public function index()
    {
        $posts = BlogPost::latest()->get();
        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.form', ['post' => new BlogPost(['status' => 'draft'])]);
    }

    public function importForm()
    {
        return view('admin.blog.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'wordpress_xml' => ['required', 'file', 'max:20480', 'mimes:xml,txt'],
        ]);

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($request->file('wordpress_xml')->get(), 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOCDATA);
        if ($xml === false || ! isset($xml->channel->item)) {
            return back()->with('error', 'The file is not a valid WordPress export (WXR) file.');
        }

        $namespaces = $xml->getDocNamespaces(true);
        $wpNamespace = $namespaces['wp'] ?? 'http://wordpress.org/export/1.2/';
        $contentNamespace = $namespaces['content'] ?? 'http://purl.org/rss/1.0/modules/content/';
        $excerptNamespace = $namespaces['excerpt'] ?? 'http://wordpress.org/export/1.2/excerpt/';

        $items = $xml->channel->item;
        $attachments = [];
        foreach ($items as $item) {
            $wp = $item->children($wpNamespace);
            if ((string) $wp->post_type === 'attachment') {
                $id = (string) $wp->post_id;
                $url = (string) $wp->attachment_url ?: (string) $item->guid;
                if ($id && $url) {
                    $attachments[$id] = $url;
                }
            }
        }

        $imported = $duplicates = $skipped = $failed = 0;
        $importErrors = [];

        foreach ($items as $item) {
            try {
                $wp = $item->children($wpNamespace);
                $postType = (string) $wp->post_type;
                if ($postType !== 'post') {
                    $skipped++;
                    continue;
                }

                $wpStatus = (string) $wp->status;
                if (! in_array($wpStatus, ['publish', 'future', 'draft', 'pending'], true)) {
                    $skipped++;
                    continue;
                }

                $title = trim((string) $item->title);
                if ($title === '') {
                    $skipped++;
                    continue;
                }

                $slug = Str::slug((string) $wp->post_name ?: $title);
                if (BlogPost::where('slug', $slug)->exists()) {
                    $duplicates++;
                    continue;
                }

                $categories = $tags = [];
                foreach ($item->category as $category) {
                    $attributes = $category->attributes();
                    $name = trim((string) $category);
                    if ($name === '') {
                        continue;
                    }
                    if ((string) ($attributes['domain'] ?? '') === 'post_tag') {
                        $tags[] = $name;
                    } elseif ((string) ($attributes['domain'] ?? '') === 'category') {
                        $categories[] = $name;
                    }
                }

                $thumbnailId = null;
                foreach ($wp->postmeta as $meta) {
                    if ((string) $meta->meta_key === '_thumbnail_id') {
                        $thumbnailId = trim((string) $meta->meta_value);
                        break;
                    }
                }

                $date = trim((string) $wp->post_date);
                $publishedAt = $date && ! str_starts_with($date, '0000-00-00') ? Carbon::parse($date) : null;
                $published = in_array($wpStatus, ['publish', 'future'], true);

                BlogPost::create([
                    'title' => $title,
                    'slug' => $slug,
                    'excerpt' => trim((string) $item->children($excerptNamespace)->encoded) ?: null,
                    'content' => (string) $item->children($contentNamespace)->encoded,
                    'cover_image' => $attachments[$thumbnailId] ?? null,
                    'category' => $categories ? implode(', ', $categories) : null,
                    'tags' => $tags ? implode(', ', $tags) : null,
                    'status' => $published ? 'published' : 'draft',
                    'meta_title' => $title,
                    'meta_desc' => trim((string) $item->description) ?: null,
                    'published_at' => $publishedAt ?: ($published ? now() : null),
                ]);
                $imported++;
            } catch (\Throwable $e) {
                $failed++;
                if (count($importErrors) < 5) {
                    $importErrors[] = $title ?? 'Unknown post';
                }
            }
        }

        return view('admin.blog.import-result', compact('imported', 'duplicates', 'skipped', 'failed', 'importErrors'));
    }

    public function store(Request $request)
    {
        $post = BlogPost::create($this->data($request));
        return redirect()->route('admin.blog.edit', $post)->with('status', 'Post saved.');
    }

    public function edit(BlogPost $post)
    {
        return view('admin.blog.form', compact('post'));
    }

    public function update(Request $request, BlogPost $post)
    {
        $post->update($this->data($request, $post));
        return back()->with('status', 'Post saved.');
    }

    public function toggle(BlogPost $post)
    {
        $publish = $post->status !== 'published';
        $post->update([
            'status' => $publish ? 'published' : 'draft',
            'published_at' => $publish ? ($post->published_at ?: now()) : $post->published_at,
        ]);
        return back()->with('status', $publish ? 'Post published.' : 'Post moved to draft.');
    }

    public function bulkStatus(Request $request)
    {
        $data = $request->validate([
            'post_ids' => ['required', 'array', 'min:1'],
            'post_ids.*' => ['integer', 'exists:blog_posts,id'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $updates = ['status' => $data['status']];
        if ($data['status'] === 'published') {
            $updates['published_at'] = now();
        }
        $updated = BlogPost::whereIn('id', $data['post_ids'])->update($updates);
        return back()->with('status', $updated . ' post(s) updated to ' . $data['status'] . '.');
    }

    public function destroy(BlogPost $post)
    {
        $post->delete();
        return redirect()->route('admin.blog.index')->with('status', 'Post deleted.');
    }

    private function data(Request $request, ?BlogPost $post = null): array
    {
        $d = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('blog_posts', 'slug')->ignore($post?->id)],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'string', 'max:500'],
            'category' => ['nullable', 'string', 'max:80'],
            'tags' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:draft,published'],
            'meta_title' => ['nullable', 'string', 'max:120'],
            'meta_desc' => ['nullable', 'string', 'max:300'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'og_image' => ['nullable', 'string', 'max:500'],
            'publish_at' => ['nullable', 'date'],
            'cover_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
        ]);

        $d['slug'] = Str::slug($d['slug'] ?: $d['title']);
        if (BlogPost::where('slug', $d['slug'])->where('id', '!=', $post?->id ?? 0)->exists()) {
            $d['slug'] .= '-' . Str::lower(Str::random(4));
        }
        if ($d['status'] === 'published') {
            $d['published_at'] = filled($d['publish_at'] ?? null)
                ? Carbon::parse($d['publish_at'])
                : ($post?->published_at ?: now());
        } elseif (! $post?->published_at) {
            $d['published_at'] = null;
        }
        unset($d['publish_at']);

        if ($request->boolean('cover_image_remove')) {
            $this->removeUploadedImage($post?->cover_image);
            $d['cover_image'] = null;
        }

        if ($request->hasFile('cover_image_file')) {
            $file = $request->file('cover_image_file');
            $directory = public_path('uploads/blog');
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            $old = $post?->cover_image;
            $filename = Str::uuid()->toString() . '.' . $file->getClientOriginalExtension();
            $file->move($directory, $filename);
            $d['cover_image'] = '/uploads/blog/' . $filename;
            $this->removeUploadedImage($old);
        }
        return $d;
    }

    private function removeUploadedImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/uploads/blog/')) {
            return;
        }
        $file = public_path(ltrim($path, '/'));
        if (is_file($file)) {
            unlink($file);
        }
    }
}
