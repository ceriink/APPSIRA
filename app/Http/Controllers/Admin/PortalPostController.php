<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalPost;
use App\Models\User;
use App\Notifications\PortalPostPublished;
use App\Services\NotificationDeliveryService;
use App\Support\PortalImage;
use App\Support\PortalSlug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortalPostController extends Controller
{
    public function index(): View
    {
        $posts = PortalPost::latest()->paginate(20);

        return view('admin.portal.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.portal.posts.form', ['post' => null]);
    }

    public function store(Request $request, NotificationDeliveryService $notifications): RedirectResponse
    {
        $validated = $this->validatePost($request);
        $published = $request->boolean('is_published');
        $imagePath = PortalImage::store($request->file('image'));
        $attachmentPath = $request->file('attachment')?->store('portal-attachments', 'public');
        unset($validated['image'], $validated['attachment'], $validated['published_at']);
        $post = PortalPost::create([
            ...$validated,
            'author_id' => $request->user()->id,
            'slug' => PortalSlug::unique($validated['title'], PortalPost::class),
            'image_path' => $imagePath,
            'attachment_path' => $attachmentPath,
            'is_published' => $published,
            'published_at' => $published ? ($request->input('published_at') ?: now()) : null,
        ]);

        if ($published) {
            $this->notifyWarga($post, $notifications);
        }

        return redirect()->route('admin.posts.index')->with('success', 'Konten berhasil disimpan.');
    }

    public function edit(PortalPost $post): View
    {
        return view('admin.portal.posts.form', compact('post'));
    }

    public function update(Request $request, PortalPost $post, NotificationDeliveryService $notifications): RedirectResponse
    {
        $validated = $this->validatePost($request);
        $wasPublished = $post->is_published;
        $oldImage = $post->image_path;
        $oldAttachment = $post->attachment_path;
        $attachmentPath = $request->file('attachment')?->store('portal-attachments', 'public') ?? $oldAttachment;
        $validated['slug'] = PortalSlug::unique($validated['title'], PortalPost::class, $post->id);
        $validated['image_path'] = PortalImage::store($request->file('image')) ?? $oldImage;
        $validated['attachment_path'] = $attachmentPath;
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['is_published']
            ? ($request->input('published_at') ?: ($post->published_at ?? now()))
            : null;
        unset($validated['image'], $validated['attachment']);
        $post->update($validated);
        PortalImage::deleteReplaced($oldImage, $post->image_path);
        if ($oldAttachment && $oldAttachment !== $post->attachment_path) {
            Storage::disk('public')->delete($oldAttachment);
        }

        if (! $wasPublished && $post->is_published) {
            $this->notifyWarga($post, $notifications);
        }

        return redirect()->route('admin.posts.index')->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(PortalPost $post): RedirectResponse
    {
        if ($post->image_path) {
            Storage::disk('public')->delete($post->image_path);
        }
        if ($post->attachment_path) {
            Storage::disk('public')->delete($post->attachment_path);
        }

        $post->delete();

        return back()->with('success', 'Konten berhasil dihapus.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:berita,pengumuman'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['required', 'string', 'max:50000'],
            'image' => ['nullable', 'image', 'max:5120'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:10240'],
            'published_at' => ['nullable', 'date', 'before_or_equal:today'],
        ]);
    }

    private function notifyWarga(PortalPost $post, NotificationDeliveryService $notifications): void
    {
        $notification = new PortalPostPublished($post);

        $notifications->sendToUsers(
            User::forCurrentTenant(),
            $notification,
            'news',
            $notification->pushPayload(),
        );
    }
}
