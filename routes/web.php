<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\InstanceController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WhatsAppProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::put('locale', [LocaleController::class, 'update'])->name('locale.update');

Route::prefix('dashboard')->group(function () {
    Route::middleware('auth')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::controller(ProfileController::class)->prefix('profile')->name('profile.')->group(function () {
            Route::get('/', 'edit')->name('edit');
            Route::patch('/', 'update')->name('update');
            Route::delete('/', 'destroy')->name('destroy');
        });

        Route::controller(InstanceController::class)->prefix('instances')->name('instances.')->group(function () {
            Route::get('/', 'index')->name('index');

            Route::middleware('can:manage-instances')->group(function () {
                Route::post('/', 'store')->name('store');
                Route::get('{key}/qr', 'qr')->name('qr');
                Route::post('{key}/connect', 'connect')->name('connect');
                Route::post('{key}/logout', 'logout')->name('logout');
                Route::delete('{key}', 'destroy')->name('destroy');
            });
        });

        Route::get('contacts', [ContactController::class, 'index'])->name('contacts.index');
        Route::get('groups', [GroupController::class, 'index'])->name('groups.index');
        Route::get('labels', [LabelController::class, 'index'])->name('labels.index');
        Route::get('whatsapp-profile', [WhatsAppProfileController::class, 'show'])->name('whatsapp-profile.show');

        Route::get('messages', [MessageController::class, 'create'])->name('messages.create');
        Route::post('messages', [MessageController::class, 'store'])->middleware('throttle:messages')->name('messages.store');

        Route::resource('users', UserController::class)
            ->except(['show', 'destroy'])
            ->middleware('can:manage-users');

        // Bookmarks from the previous Portuguese URLs keep working.
        Route::redirect('instancias', '/dashboard/instances');
        Route::redirect('contatos', '/dashboard/contacts');
        Route::redirect('grupos', '/dashboard/groups');
        Route::redirect('rotulos', '/dashboard/labels');
        Route::redirect('mensagens', '/dashboard/messages');
        Route::redirect('profileWpp', '/dashboard/whatsapp-profile');
        Route::redirect('usuarios', '/dashboard/users');
    });

    require __DIR__.'/auth.php';
});
