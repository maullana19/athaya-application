<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class ViewServiceProvider extends ServiceProvider
{

    public function register(): void {}

    public function boot(): void
    {
        View::composer('*', function ($view) {
            $breadcrumbs = [];
            $currentRouteName = Route::currentRouteName();

            // Tambahkan Dashboard sebagai item default
            $breadcrumbs[] = ['label' => 'Dashboard', 'url' => route('admin.dashboard')];

            if (Str::startsWith($currentRouteName, 'admin.bill.')) {
                $breadcrumbs[] = ['label' => 'Tagihan', 'url' => route('admin.bill.index')];
            }

            if (Str::startsWith($currentRouteName, 'admin.category.')) {
                $breadcrumbs[] = ['label' => 'Kategori', 'url' => route('admin.category.index')];
            }

            if (Str::startsWith($currentRouteName, 'admin.service.')) {
                $breadcrumbs[] = ['label' => 'Layanan Pembayaran', 'url' => route('admin.service.index')];
            }

            if (Str::startsWith($currentRouteName, 'admin.manual-payment.')) {
                $breadcrumbs[] = ['label' => 'Data Pembayaran', 'url' => route('admin.manual-payment.index')];
            }

            if (Str::startsWith($currentRouteName, 'admin.bank.')) {
                $breadcrumbs[] = ['label' => 'Akun Bank', 'url' => route('admin.bank.index')];
            }

            if (Str::startsWith($currentRouteName, 'admin.student.')) {
                $breadcrumbs[] = ['label' => 'Data Siswa', 'url' => route('admin.student.index')];
            }

            if (Str::startsWith($currentRouteName, 'admin.user.')) {
                $breadcrumbs[] = ['label' => 'Data OrangTua/User', 'url' => route('admin.user.index')];
            }

            if (Str::startsWith($currentRouteName, 'admin.post-category.')) {
                $breadcrumbs[] = ['label' => 'Kategori Posting', 'url' => route('admin.post-category.index')];
            }

            if (Str::startsWith($currentRouteName, 'admin.post.')) {
                $breadcrumbs[] = ['label' => 'Posting', 'url' => route('admin.post.index')];
            }

            if (Str::startsWith($currentRouteName, 'admin.log.')) {
                $breadcrumbs[] = ['label' => 'Log System', 'url' => route('admin.log.index')];
            }



            // Anda bisa tambahkan logika untuk route lain di sini
            // if (Str::startsWith($currentRouteName, 'admin.product.')) { ... }

            $view->with('breadcrumbs', $breadcrumbs);
        });
    }
}
