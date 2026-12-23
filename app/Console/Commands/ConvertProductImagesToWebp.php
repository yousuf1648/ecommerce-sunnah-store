<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class ConvertProductImagesToWebp extends Command
{
    protected $signature = 'product:convert-webp
                            {--dry-run : Only show what would be converted}
                            {--delete-old : Delete the old jpg/png files after converting}
                            {--quality=80 : WebP quality (0-100)}';

    protected $description = 'Convert existing product images (cover + others, all sizes) to WebP and update the database';

    // every product image is stored in these sizes
    protected $prefixes = ['', 'xxsmall-', 'cropped-'];

    protected $disk;

    public function handle()
    {
        if (!function_exists('imagewebp')) {
            $this->error('GD WebP support is missing on this PHP (imagewebp not found).');
            return 1;
        }

        $this->disk = Storage::disk('public');
        $dryRun = (bool) $this->option('dry-run');
        $quality = (int) $this->option('quality');

        $stats = ['products' => 0, 'images' => 0, 'files' => 0, 'skipped' => 0, 'failed' => 0];

        DB::table('products')
            ->select('id', 'cover_photo', 'others_photo')
            ->orderBy('id')
            ->chunk(100, function ($products) use ($dryRun, $quality, &$stats) {
                foreach ($products as $product) {
                    $update = [];

                    // cover photo
                    if ($product->cover_photo) {
                        $new = $this->convertImage($product->cover_photo, $dryRun, $quality, $stats);
                        if ($new !== $product->cover_photo) {
                            $update['cover_photo'] = $new;
                        }
                    }

                    // others photo ("a.jpg|b.png")
                    if ($product->others_photo) {
                        $names = explode('|', $product->others_photo);
                        $newNames = [];
                        foreach ($names as $name) {
                            $newNames[] = $name === '' ? $name : $this->convertImage($name, $dryRun, $quality, $stats);
                        }
                        $newOthers = implode('|', $newNames);
                        if ($newOthers !== $product->others_photo) {
                            $update['others_photo'] = $newOthers;
                        }
                    }

                    if ($update) {
                        $stats['products']++;
                        $this->line("Product #{$product->id}: ".json_encode($update));
                        if (!$dryRun) {
                            // query builder so updated_at stays as is
                            DB::table('products')->where('id', $product->id)->update($update);
                        }
                    }
                }
            });

        $this->info(($dryRun ? '[dry-run] ' : '')."Products updated: {$stats['products']}, images: {$stats['images']}, files written: {$stats['files']}, skipped: {$stats['skipped']}, failed: {$stats['failed']}");

        return 0;
    }

    /**
     * Convert one image (all of its sizes) and return the name to store in the database.
     * On any problem the old name is returned, so the database never points to a missing file.
     */
    protected function convertImage($name, $dryRun, $quality, array &$stats)
    {
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if ($ext === 'webp' || $name === 'default.png') {
            return $name;
        }

        if (!$this->disk->exists('product/'.$name)) {
            $this->warn("  missing: product/{$name} (skipped)");
            $stats['skipped']++;
            return $name;
        }

        $newName = pathinfo($name, PATHINFO_FILENAME).'.webp';

        if ($dryRun) {
            $stats['images']++;
            $this->line("  {$name} -> {$newName}");
            return $newName;
        }

        $written = [];
        try {
            foreach ($this->prefixes as $prefix) {
                $old = 'product/'.$prefix.$name;
                if (!$this->disk->exists($old)) {
                    continue;
                }
                $webp = Image::make($this->disk->get($old))->stream('webp', $quality);
                $this->disk->put('product/'.$prefix.$newName, $webp);
                $written[] = $prefix;
            }
        } catch (\Exception $e) {
            $this->error("  failed: {$name} ({$e->getMessage()})");
            // roll back the files written for this image
            foreach ($written as $prefix) {
                $this->disk->delete('product/'.$prefix.$newName);
            }
            $stats['failed']++;
            return $name;
        }

        $stats['images']++;
        $stats['files'] += count($written);

        if ($this->option('delete-old')) {
            foreach ($written as $prefix) {
                $this->disk->delete('product/'.$prefix.$name);
            }
        }

        return $newName;
    }
}
