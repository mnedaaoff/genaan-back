<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(): JsonResponse
    {
        $posts = Post::orderByDesc('id')->get()->map(fn ($p) => $this->format($p));
        return response()->json(['data' => $posts]);
    }

    public function show(int $id): JsonResponse
    {
        $post = Post::findOrFail($id);
        return response()->json(['data' => $this->format($post)]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'image'   => ['nullable', 'string'],
        ]);

        $post = Post::create([
            'admin_id'   => $request->user()?->id,
            'title'      => $data['title'],
            'slug'       => Str::slug($data['title']) . '-' . time(),
            'content'    => $data['content'],
            'excerpt'    => $data['excerpt'] ?? Str::limit(strip_tags($data['content']), 160),
            'image'      => $data['image'] ?? null,
            'created_at' => now(),
        ]);

        return response()->json(['data' => $this->format($post)], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $post = Post::findOrFail($id);
        $data = $request->validate([
            'title'   => ['sometimes', 'string', 'max:255'],
            'content' => ['sometimes', 'string'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'image'   => ['nullable', 'string'],
        ]);

        if (isset($data['title'])) {
            $post->title = $data['title'];
            $post->slug  = Str::slug($data['title']) . '-' . $post->id;
        }
        if (isset($data['content'])) {
            $post->content = $data['content'];
            if (! isset($data['excerpt'])) {
                $post->excerpt = Str::limit(strip_tags($data['content']), 160);
            }
        }
        if (array_key_exists('excerpt', $data)) $post->excerpt = $data['excerpt'];
        if (array_key_exists('image', $data))   $post->image   = $data['image'];

        $post->save();

        return response()->json(['data' => $this->format($post)]);
    }

    public function destroy(int $id): JsonResponse
    {
        Post::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted.']);
    }

    private function format(Post $p): array
    {
        return [
            'id'          => $p->id,
            'title'       => $p->title,
            'slug'        => $p->slug ?? Str::slug($p->title ?? ''),
            'excerpt'     => $p->excerpt ?? Str::limit(strip_tags($p->content ?? ''), 160),
            'body'        => $p->content,
            'cover_image' => $p->image,
            'published'   => true,
            'author'      => ['id' => $p->admin_id, 'name' => 'Genaan Team'],
            'created_at'  => $p->created_at,
            'updated_at'  => $p->created_at,
        ];
    }
}
