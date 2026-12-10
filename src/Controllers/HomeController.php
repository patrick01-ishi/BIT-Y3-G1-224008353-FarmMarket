<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Models\{Payment, Produce};
use App\Support\{Auth, Flash, View};
final class HomeController {
    public function index(): void {
        $pay = null;
        if (Auth::check()) { try { $pay = Payment::summary(Auth::role(), Auth::id()); } catch (\Throwable $e) { /* old DB without payments */ } }
        View::render('home/index', ['pay' => $pay,
            'title' => 'Home', 'stats' => Produce::stats(),
            'latest' => array_slice(Produce::all('', true), 0, 6),
            'success' => Flash::get('success'),
        ]);
    }
}
