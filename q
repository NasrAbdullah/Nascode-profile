warning: in the working copy of 'app/Http/Controllers/Admin/ProjectController.php', CRLF will be replaced by LF the next time Git touches it
warning: in the working copy of 'routes/web.php', CRLF will be replaced by LF the next time Git touches it
[1mdiff --git a/app/Http/Controllers/Admin/ProjectController.php b/app/Http/Controllers/Admin/ProjectController.php[m
[1mindex 8cb20cd..328df2d 100644[m
[1m--- a/app/Http/Controllers/Admin/ProjectController.php[m
[1m+++ b/app/Http/Controllers/Admin/ProjectController.php[m
[36m@@ -148,17 +148,23 @@[m [mpublic function update(Request $request, Project $project)[m
         $project->is_published = $request->boolean('is_published');[m
         $project->sort_order = $validated['sort_order'] ?? 0;[m
 [m
[31m-        if ($request->hasFile('image')) {[m
[31m-            if ($project->image) {[m
[31m-                Storage::disk('public')->delete($project->image);[m
[31m-            }[m
[32m+[m[32m        $oldImage = $project->image;[m
 [m
[31m-            $project->image = $request->file('image')[m
[32m+[m[32m        if ($request->hasFile('image')) {[m
[32m+[m[32m            $newPath = $request->file('image')[m
                 ->store('projects', 'public');[m
[32m+[m
[32m+[m[32m            if ($newPath) {[m
[32m+[m[32m                $project->image = $newPath;[m
[32m+[m[32m            }[m
         }[m
 [m
         $project->save();[m
 [m
[32m+[m[32m        if ($request->hasFile('image') && $oldImage && $oldImage !== $project->image) {[m
[32m+[m[32m            Storage::disk('public')->delete($oldImage);[m
[32m+[m[32m        }[m
[32m+[m
         $project->skills()->sync($validated['skills'] ?? []);[m
 [m
         return redirect()[m
[1mdiff --git a/routes/web.php b/routes/web.php[m
[1mindex 78eeaf2..78addde 100644[m
[1m--- a/routes/web.php[m
[1m+++ b/routes/web.php[m
[36m@@ -80,4 +80,22 @@[m
 Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {[m
     Route::get('settings', [\App\Http\Controllers\Admin\SiteSettingController::class, 'index'])->name('settings.index');[m
     Route::put('settings', [\App\Http\Controllers\Admin\SiteSettingController::class, 'update'])->name('settings.update');[m
[31m-});[m
\ No newline at end of file[m
[32m+[m[32m});[m
[32m+[m
[32m+[m[32muse Illuminate\Support\Facades\Storage;[m
[32m+[m
[32m+[m[32mRoute::get('/storage/{path}', function (string $path) {[m
[32m+[m[32m    $cleanPath = ltrim($path, '/');[m
[32m+[m
[32m+[m[32m    if ($cleanPath === '' || str_contains($cleanPath, '..')) {[m
[32m+[m[32m        abort(404);[m
[32m+[m[32m    }[m
[32m+[m
[32m+[m[32m    $disk = Storage::disk('public');[m
[32m+[m
[32m+[m[32m    if (!$disk->exists($cleanPath)) {[m
[32m+[m[32m        abort(404);[m
[32m+[m[32m    }[m
[32m+[m
[32m+[m[32m    return $disk->response($cleanPath);[m
[32m+[m[32m})->where('path', '.*');[m
\ No newline at end of file[m
