<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    public function test_custom_error_pages_render_correctly(): void
    {
        config(['app.debug' => false]);

        $cases = [
            403 => 'الوصول مرفوض',
            404 => 'الصفحة غير موجودة',
            419 => 'انتهت صلاحية الجلسة',
            429 => 'طلبات كثيرة جداً',
            500 => 'حدث خطأ داخلي',
            503 => 'الخدمة غير متاحة مؤقتاً',
        ];

        foreach ($cases as $status => $title) {
            $uri = "/__error-test/{$status}";

            Route::get($uri, function () use ($status) {
                abort($status);
            });

            $response = $this->get($uri);

            $response->assertStatus($status)
                ->assertSee((string) $status)
                ->assertSee($title);

            fwrite(STDOUT, "Verified HTTP {$status}: {$title}" . PHP_EOL);
        }
    }
}
