<?php

use App\Models\{
    User,
    Course,
    Permission,
    Image
};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/one-to-one', function() {
    $user = User::first();

    $user->preference()->create([
        'background_color' => '#000',
    ]);

    $user->refresh();

    dd($user->preference);
});

Route::get('/one-to-many', function () {
    // $course = Course::create(['name' => 'Curso de Laravel']);
    $course = Course::first();

    $data = ['name' => 'Módulo 1'];

    $modules = $course->modules()->create($data);

    dd($modules);
});

Route::get('/many-to-many', function () {
    $user = User::with('permissions')->find(1);

    $permission1 = Permission::firstOrCreate(['name' => 'admin']);
    $permission2 = Permission::firstOrCreate(['name' => 'editor']);
    $permission3 = Permission::firstOrCreate(['name' => 'viewer']);
    
    if (!$user->permissions()->where('permission_id', $permission1->id)->exists()) {
        $user->permissions()->saveMany([
            $permission1,
            $permission2,
            $permission3,
        ]);
    } else {
        dd('Já possui a permissão');
    }

    $user->refresh();

    dd($user->permissions);
});

Route::get('/many-to-many-pivot', function () {
    $user = User::with('permissions')->find(1);
    $user->permissions()->attach([
        1 => ['active' => false],
        3 => ['active' => true],
    ]);

    $user->refresh();

    echo "<b>{$user->name}</b><br>";

    foreach ($user->permissions as $permission) {
        echo "{$permission->name} - {$permission->pivot->active} - {$permission->pivot->created_at} <br>";
    }
});

Route::get('/one-to-one-polymorphic', function () {
    $user = User::first();

    $user->image()->save(
        new Image(['path' => 'path/to/image.jpg'])
    );

    dd($user->image->path);
});

Route::get('/one-to-many-polymorphic', function () {
    $course = Course::first();

    $course->comments()->create([
        'subject' => 'Comentário 1',
        'content' => 'Conteúdo do comentário 1',
    ]);

    dd($course->comments);
});

Route::get('/many-to-many-polymorphic', function () {
    $course = Course::first();

    $course->tags()->create([
        'name' => 'Laravel',
        'color' => 'red',
    ]);

    dd($course->tags);
});
