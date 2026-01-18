<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Frontend\indexController;
use App\Http\Controllers\Frontend\aboutController;
use App\Http\Controllers\Frontend\blogsController;
use App\Http\Controllers\Frontend\courseController;
use App\Http\Controllers\Frontend\javaController;
use App\Http\Controllers\Frontend\meanstackController;
use App\Http\Controllers\Frontend\mernstackController;
use App\Http\Controllers\Frontend\nodejsController;
use App\Http\Controllers\Frontend\phpController;
use App\Http\Controllers\Frontend\pythonController;
use App\Http\Controllers\Frontend\serviceController;
use App\Http\Controllers\Frontend\teamController;
use App\Http\Controllers\Frontend\contactsController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminVideoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// frontend route
Route::get('/about', [aboutController::class, 'index']);
Route::get('/blog', [blogsController::class, 'index']);
Route::get('/contact', [contactsController::class, 'index']);
Route::get('/course', [courseController::class, 'index']);
Route::get('/', [indexController::class, 'index']);


Route::get('/java', [javaController::class, 'index']);
Route::get('/meanstack', [meanstackController::class, 'index']);
Route::get('/mernstack', [mernstackController::class, 'index']);
Route::get('/nodejs', [nodejsController::class, 'index']);
Route::get('/php', [phpController::class, 'index']);
Route::get('/python', [pythonController::class, 'index']);
Route::get('/service', [serviceController::class, 'index']);
Route::get('/team', [teamController::class, 'index']);



// admin

Route::middleware(['auth', 'verified'])->group(function () {
    // Dynamic dashboard redirection based on user type
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->type === 'A') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->type === 'SA') {
            return redirect()->route('superadmin.dashboard');
        } 
        return redirect()->route('login');
    })->name('dashboard');

    // Other routes
    Route::get('/admin/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/superadmin/dashboard', [DashboardController::class, 'superadminDashboard'])->name('superadmin.dashboard');
});



Route::group(['middleware' => ['auth']], function() {
    Route::resource('/superadmin/dashboard/gallery', GalleryController::class)->names([
    'index' => 'Gallery.index',
    'create' => 'Gallery.create',
    'store' => 'Gallery.store',
    'edit' => 'Gallery.edit',
    'update' => 'Gallery.update',
    'destroy' => 'Gallery.destroy',
]);




    Route::resource('/superadmin/dashboard/Blog', BlogController::class)->names([
         'index' => 'Blog.index',
          'create' => 'Blog.create',
          'store' => 'Blog.store',
          'edit' => 'Blog.edit',
          'update' => 'Blog.update',
          'destroy' => 'Blog.destroy',
    ]);

    Route::resource('Contact', ContactController::class)->names([
         'index' => 'Contact.index',
          
    ]);

 

Route::resource('/superadmin/dashboard/video', VideoController::class)->names([
    'index'   => 'video.index',
    'create'  => 'video.create',
    'store'   => 'video.store',
    'edit'    => 'video.edit',
    'update'  => 'video.update',
    'destroy' => 'video.destroy',
    'show'    => 'video.show',
]);


  Route::resource('/admin/dashboard/Blog',AdminBlogController::class)->names([
    'index'   => 'Blog.index',
    'create'  => 'Blog.create',
    'store'   => 'Blog.store',
    'edit'    => 'Blog.edit',
    'update'  => 'Blog.update',
    'destroy' => 'Blog.destroy',
    'show'    => 'Blog.show',
]);

  Route::resource('/admin/dashboard/Blog',AdminBlogController::class)->names([
    'index'   => 'Blog.index',
    'create'  => 'Blog.create',
    'store'   => 'Blog.store',
    'edit'    => 'Blog.edit',
    'update'  => 'Blog.update',
    'destroy' => 'Blog.destroy',
    'show'    => 'Blog.show',
]);

  Route::resource('/admin/dashboard/Gallery',AdminGalleryController::class)->names([
    'index'   => 'Gallery.index',
    'create'  => 'Gallery.create',
    'store'   => 'Gallery.store',
    'edit'    => 'Gallery.edit',
    'update'  => 'Gallery.update',
    'destroy' => 'Gallery.destroy',
    'show'    => 'Gallery.show',
]);

  Route::resource('/admin/dashboard/video',AdminVideoController::class)->names([
    'index'   => 'video.index',
    'create'  => 'video.create',
    'store'   => 'video.store',
    'edit'    => 'video.edit',
    'update'  => 'video.update',
    'destroy' => 'video.destroy',
    'show'    => 'video.show',
]);




});




//Frontend routes

Route::get('/', [IndexController::class, 'index']);
Route::get('/About', [AboutController::class, 'index']);
Route::get('/blogs', [blogsController::class, 'index']);
Route::get('/course', [CourseController::class, 'index']);
Route::get('/contacts', [contactsController::class, 'index']);
Route::post('/contact/store', [contactsController::class, 'store'])->name('contact.store');
Route::get('/Service', [ServiceController::class, 'index']);
Route::get('/Team', [TeamController::class, 'index']);
Route::get('/java', [JavaController::class, 'index']);
Route::get('/meanstack', [MeanstackController::class, 'index']);
Route::get('/mernstack', [MernstackController::class, 'index']);
Route::get('/nodejs', [NodejsController::class, 'index']);
Route::get('/php', [phpController::class, 'index']);
Route::get('/python', [PythonController::class, 'index']);




//Auth
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');