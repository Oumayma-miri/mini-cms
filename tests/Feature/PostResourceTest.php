<?php

use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\Tag;

it('includes tag names and omits body from the post collection', function () {
    $posts = Post::factory()->published()->count(2)->create(['body' => 'Article body content']);
    $laravelTag = Tag::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
    $cmsTag = Tag::factory()->create(['name' => 'Mini CMS', 'slug' => 'mini-cms']);

    foreach ($posts as $post) {
        $post->tags()->attach([$laravelTag->id, $cmsTag->id]);
    }

    $response = $this->getJson(route('api.posts.index'))
        ->assertOk()
        ->assertJsonMissingPaths(['data.0.body', 'data.1.body']);

    $postData = $response->json('data');
    expect($postData)->toHaveCount(2);

    foreach ($postData as $postResource) {
        $tagNames = $postResource['tags'];
        sort($tagNames);

        expect($tagNames)->toBe(['Laravel', 'Mini CMS']);
    }
});

it('includes tag names and body in the post detail', function () {
    $post = Post::factory()->published()->create(['body' => 'Full article body content']);
    $laravelTag = Tag::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
    $cmsTag = Tag::factory()->create(['name' => 'Mini CMS', 'slug' => 'mini-cms']);
    $post->tags()->attach([$laravelTag->id, $cmsTag->id]);

    $response = $this->getJson(route('api.posts.show', $post))
        ->assertOk()
        ->assertJsonPath('data.body', 'Full article body content');

    $tagNames = $response->json('data.tags');
    sort($tagNames);

    expect($tagNames)->toBe(['Laravel', 'Mini CMS']);
});

it('omits tag names when the relation has not been loaded', function () {
    $resource = new PostResource(Post::factory()->create());

    $data = $resource->resolve(request());

    expect(array_key_exists('tags', $data))->toBeFalse();
});
