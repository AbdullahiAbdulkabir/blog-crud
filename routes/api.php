<?php

use App\Http\Controllers\Blogs\CreateController as BlogCreateController;
use App\Http\Controllers\Blogs\DeleteController as BlogDeleteController;
use App\Http\Controllers\Blogs\EditController as BlogEditController;
use App\Http\Controllers\Blogs\GetController as BlogGetController;
use App\Http\Controllers\Blogs\ListController as BlogListController;
use App\Http\Controllers\Posts\CreateController;
use App\Http\Controllers\Posts\CreatePostCommentController;
use App\Http\Controllers\Posts\CreatePostLikeController;
use App\Http\Controllers\Posts\DeleteController;
use App\Http\Controllers\Posts\EditController;
use App\Http\Controllers\Posts\GetController;
use App\Http\Controllers\Posts\ListController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware(['api.key'])->group(function () {

    Route::prefix('blogs')->group(function (Router $blog) {
        $blog->get('', BlogListController::class);
        $blog->get('{blog}', BlogGetController::class);
        $blog->post('', BlogCreateController::class);
        $blog->post('{blog}', BlogEditController::class);
        $blog->delete('{blog}', BlogDeleteController::class);

    });

    Route::prefix('posts')->group(function (Router $post) {
        $post->get('', ListController::class);
        $post->get('{post}', GetController::class);
        $post->post('', CreateController::class);
        $post->post('{post}', EditController::class);
        $post->delete('{post}', DeleteController::class);

        $post->post('{post}/like', CreatePostLikeController::class);
        $post->post('{post}/comment', CreatePostCommentController::class);


    });

});
