# Laravel Gates and Policies: Who Is Allowed to Do What 🛂

![Laravel Gates and Policies: Who Is Allowed to Do What](cover.png)

> Check rights in Laravel with gates and policies, use can in controllers, routes and Blade, and add simple roles with an enum.

📖 Read on the blog: [blog.zimin.dev/laravel-authorization-gates-policies-roles](https://blog.zimin.dev/laravel-authorization-gates-policies-roles/)

▶️ Live demo: [zimindev.github.io/blog-laravel-gates-policies](https://zimindev.github.io/blog-laravel-gates-policies/)

Hi, friends! Authentication asks "who are you?", and authorisation asks "are you allowed to?". If you forget the second question, anyone will edit someone else's article by changing the number in the address.

```php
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
```

## A gate: a simple question

`app/Providers/AppServiceProvider.php`:

```php
public function boot(): void
{
    Gate::define('see-reports', fn (User $user) => $user->is_manager);
}
```

```php
Gate::authorize('see-reports');           // no right: the 403 page
if (Gate::allows('see-reports')) { }
```

A gate is good for actions that are not tied to a model.

## A policy: the rules of one model

```bash
php artisan make:policy PostPolicy --model=Post
```

Laravel finds `PostPolicy` for the `Post` model by name, so usually you do not need to connect it anywhere.

`app/Policies/PostPolicy.php`:

```php
public function view(?User $user, Post $post): bool
{
    return $post->is_published || $user?->id === $post->user_id;
}

public function create(User $user): bool
{
    return $user->hasVerifiedEmail();
}

public function update(User $user, Post $post): Response
{
    return $user->id === $post->user_id
        ? Response::allow()
        : Response::denyAsNotFound();
}
```

The question mark in `?User` lets guests in to the check. `denyAsNotFound` answers 404: a stranger will not even learn that such a record exists.

## Where to check

```php
// in a controller
public function update(UpdatePostRequest $request, Post $post)
{
    Gate::authorize('update', $post);
    // ...
}

// in a route
Route::put('/posts/{post}', [PostController::class, 'update'])->can('update', 'post');
Route::post('/posts', [PostController::class, 'store'])->can('create', Post::class);

// anywhere
$user->can('update', $post);
```

```blade
@can('update', $post)
  <a href="{{ route('posts.edit', $post) }}">Edit</a>
@endcan
```

A hidden button is not protection: the request can be sent without it. `@can` is for beauty, and the check in the controller or the route is for safety.

## Roles without a package

`app/Enums/Role.php`:

```php
enum Role: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Reader = 'reader';

    public function canPublish(): bool
    {
        return $this !== self::Reader;
    }
}
```

`app/Models/User.php`:

```php
protected function casts(): array
{
    return ['role' => Role::class];
}
```

For three roles this is enough. When the rights are set up in an admin panel and there are dozens of them, look at the package `spatie/laravel-permission`.

Do not put `role` into `#[Fillable]`, otherwise someone will send `role=admin` in the registration form.

## Only your own in a list

A policy checks one record. For lists limit the query itself:

```php
$posts = $request->user()->posts()->latest()->paginate();
```

Read more: [Authorization in the Laravel documentation](https://laravel.com/docs/13.x/authorization).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real Laravel application in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-laravel-playground](https://github.com/zimindev/blog-laravel-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-a-gate-a-simple-question.php](examples/02-a-gate-a-simple-question.php)
- [03-a-gate-a-simple-question.php](examples/03-a-gate-a-simple-question.php)
- [04-a-policy-the-rules-of-one-model.sh](examples/04-a-policy-the-rules-of-one-model.sh)
- [05-a-policy-the-rules-of-one-model.php](examples/05-a-policy-the-rules-of-one-model.php)
- [06-where-to-check.php](examples/06-where-to-check.php)
- [07-where-to-check.blade.php](examples/07-where-to-check.blade.php)
- [08-roles-without-a-package.php](examples/08-roles-without-a-package.php)
- [09-roles-without-a-package.php](examples/09-roles-without-a-package.php)
- [10-only-your-own-in-a-list.php](examples/10-only-your-own-in-a-list.php)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
