<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->pretending() || ! Schema::hasColumn('listings', 'deleted_at')) {
            Schema::table('listings', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        if (DB::connection()->pretending()) {
            return;
        }

        $demoImages = [
            'Đèn học để bàn' => 'demo/lamp.webp',
            'Balo thời trang' => 'demo/backpack-main.webp',
            'Laptop ASUS i3' => 'demo/laptop.webp',
            'Giáo trình Kinh tế vi mô' => 'demo/textbook.webp',
        ];

        $demoListings = DB::table('listings')
            ->join('users', 'users.id', '=', 'listings.user_id')
            ->where('users.email', 'demo@unishare.example')
            ->whereIn('listings.title', array_keys($demoImages))
            ->get(['listings.id', 'listings.title', 'listings.images']);

        $demoIds = $demoListings->filter(function ($listing) use ($demoImages) {
            $firstImage = json_decode($listing->images, true)[0] ?? null;

            return isset($demoImages[$listing->title]) && $demoImages[$listing->title] === $firstImage;
        })->pluck('id');

        DB::table('listings')->whereIn('id', $demoIds)->update(['deleted_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
