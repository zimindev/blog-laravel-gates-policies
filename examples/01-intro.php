<?php
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

class PostPolicy
{
    public function before(User $user): ?bool
    {
        return $user->role === 'admin' ? true : null; // null = check further
    }

    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id && ! $post->is_published;
    }
}

#[UsePolicy(PostPolicy::class)]
class Post extends Model { protected $guarded = []; }

$people = [
    'Olena (author)' => (new User)->forceFill(['id' => 1, 'role' => 'user']),
    'Max (stranger)' => (new User)->forceFill(['id' => 2, 'role' => 'user']),
    'Ira (admin)' => (new User)->forceFill(['id' => 3, 'role' => 'admin']),
];
$post = new Post(['user_id' => 1, 'is_published' => true]);

foreach ($people as $name => $user) {
    echo str_pad($name, 16);
    foreach (['update', 'delete'] as $action) {
        echo $action, Gate::forUser($user)->allows($action, $post) ? ' ✅  ' : ' ⛔  ';
    }
    echo "\n";
}
