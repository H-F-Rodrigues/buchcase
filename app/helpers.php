<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('public_file_url')) {
    /**
     * Retorna a URL pública de um arquivo salvo no disco "public",
     * funcionando tanto com o disco local (symlink storage/) quanto
     * com um bucket S3-compatível PRIVADO (ex: Backblaze B2), caso
     * em que gera uma URL assinada temporária.
     */
    function public_file_url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $driver = config('filesystems.disks.public.driver', 'local');

        if ($driver === 's3') {
            // Se o bucket for público (ex: Cloudflare R2 com Public Access habilitado
            // e AWS_URL configurada), usa a URL pública direta — mais rápido, sem
            // precisar assinar a requisição.
            if (! empty(config('filesystems.disks.public.url'))) {
                return Storage::disk('public')->url($path);
            }

            // Caso contrário (bucket privado, ex: Backblaze B2), gera uma URL
            // assinada válida por 2 horas.
            return Storage::disk('public')->temporaryUrl(
                $path,
                now()->addHours(2)
            );
        }

        return asset('storage/' . $path);
    }
}
