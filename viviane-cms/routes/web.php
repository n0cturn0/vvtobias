<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\HeroController;
use App\Http\Controllers\Admin\HeroTickerController;
use App\Http\Controllers\Admin\HeroStatController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\FooterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.hero.edit');
});

Route::get('/dashboard', function () {
    return redirect()->route('admin.hero.edit');
})->middleware(['auth'])->name('dashboard');

Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    Route::get('brand',  [BrandController::class, 'edit'])->name('brand.edit');
    Route::put('brand',  [BrandController::class, 'update'])->name('brand.update');

    Route::get('hero',   [HeroController::class, 'edit'])->name('hero.edit');
    Route::put('hero',   [HeroController::class, 'update'])->name('hero.update');

    Route::get('hero/tickers',            [HeroTickerController::class, 'index'])->name('hero.tickers');
    Route::post('hero/tickers',           [HeroTickerController::class, 'store'])->name('hero.tickers.store');
    Route::put('hero/tickers/{heroTicker}',    [HeroTickerController::class, 'update'])->name('hero.tickers.update');
    Route::delete('hero/tickers/{heroTicker}', [HeroTickerController::class, 'destroy'])->name('hero.tickers.destroy');
    Route::post('hero/tickers/reorder',   [HeroTickerController::class, 'reorder'])->name('hero.tickers.reorder');

    Route::get('hero/stats',              [HeroStatController::class, 'index'])->name('hero.stats');
    Route::put('hero/stats/{heroStat}',        [HeroStatController::class, 'update'])->name('hero.stats.update');

    Route::get('about',  [AboutController::class, 'edit'])->name('about.edit');
    Route::put('about',  [AboutController::class, 'update'])->name('about.update');

    Route::get('projects',                    [ProjectController::class, 'index'])->name('projects.index');
    Route::get('projects/create',             [ProjectController::class, 'create'])->name('projects.create');
    Route::post('projects',                   [ProjectController::class, 'store'])->name('projects.store');
    Route::get('projects/{project}/edit',     [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('projects/{project}',          [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('projects/{project}',       [ProjectController::class, 'destroy'])->name('projects.destroy');
    Route::put('projects/header',             [ProjectController::class, 'updateHeader'])->name('projects.header');

    Route::get('contact', [ContactController::class, 'edit'])->name('contact.edit');
    Route::put('contact', [ContactController::class, 'update'])->name('contact.update');

    Route::get('footer',                          [FooterController::class, 'edit'])->name('footer.edit');
    Route::put('footer',                          [FooterController::class, 'update'])->name('footer.update');
    Route::put('footer/social/{social}',          [FooterController::class, 'updateSocial'])->name('footer.social.update');
    Route::post('footer/social',                  [FooterController::class, 'storeSocial'])->name('footer.social.store');
    Route::delete('footer/social/{social}',       [FooterController::class, 'destroySocial'])->name('footer.social.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
