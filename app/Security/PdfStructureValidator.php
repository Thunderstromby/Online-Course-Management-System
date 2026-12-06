<?php

namespace App\Security;

use Symfony\Component\Process\Process;
use Throwable;

final class PdfStructureValidator
{
    public function isSafe(string $path): bool
    {
        if (! is_file($path) || filesize($path) === false || filesize($path) > 20 * 1024 * 1024) {
            return false;
        }

        try {
            $process = new Process([
                PHP_BINARY,
                '-d', 'memory_limit=96M',
                '-d', 'max_execution_time=6',
                base_path('scripts/validate-pdf.php'),
                $path,
            ], base_path());
            $process->setTimeout(8);
            $process->run();

            return $process->isSuccessful();
        } catch (Throwable) {
            return false;
        }
    }
}
