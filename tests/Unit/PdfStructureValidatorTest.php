<?php

namespace Tests\Unit;

use App\Security\PdfStructureValidator;
use Tests\TestCase;

class PdfStructureValidatorTest extends TestCase
{
    private function withPdf(string $content, callable $assertion): void
    {
        $path = tempnam(sys_get_temp_dir(), 'nexora-pdf-');
        file_put_contents($path, $content);

        try {
            $assertion(app(PdfStructureValidator::class)->isSafe($path));
        } finally {
            @unlink($path);
        }
    }

    private function pdf(string $catalogEntries = ''): string
    {
        $objects = [
            '<< /Type /Catalog /Pages 2 0 R '.$catalogEntries.' >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 300 300] >>',
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $index => $object) {
            $offsets[] = strlen($pdf);
            $pdf .= ($index + 1)." 0 obj\n{$object}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 4\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= sprintf('%010d 00000 n ', $offset)."\n";
        }
        $pdf .= "trailer\n<< /Size 4 /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";

        return $pdf;
    }

    private function compressedCatalogPdf(): string
    {
        $pdf = "%PDF-1.5\n";
        $offsets = [0 => 0];
        $offsets[2] = strlen($pdf);
        $pdf .= "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n";
        $offsets[3] = strlen($pdf);
        $pdf .= "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 300 300] >>\nendobj\n";
        $offsets[4] = strlen($pdf);
        $pdf .= "4 0 obj\n<< >>\nendobj\n";
        $objectBody = '<< /Type /Catalog /Pages 2 0 R /Open#41ction << /S /JavaScript /JS (app.alert) >> >>';
        $objectStream = "1 0 {$objectBody}";
        $offsets[5] = strlen($pdf);
        $pdf .= "5 0 obj\n<< /Type /ObjStm /N 1 /First 4 /Length ".strlen($objectStream)." >>\nstream\n{$objectStream}\nendstream\nendobj\n";
        $offsets[6] = strlen($pdf);

        $xref = pack('CNn', 0, 0, 65535);
        $xref .= pack('CNn', 2, 5, 0);
        for ($number = 2; $number <= 6; $number++) {
            $xref .= pack('CNn', 1, $offsets[$number], 0);
        }
        $pdf .= "6 0 obj\n<< /Type /XRef /Size 7 /Root 1 0 R /W [1 4 2] /Index [0 7] /Length ".strlen($xref)." >>\nstream\n{$xref}\nendstream\nendobj\n";
        $pdf .= "startxref\n{$offsets[6]}\n%%EOF\n";

        return $pdf;
    }

    public function test_accepts_well_formed_pdf(): void
    {
        $this->withPdf($this->pdf(), fn (bool $safe) => $this->assertTrue($safe));
    }

    public function test_rejects_truncated_and_invalid_cross_reference_documents(): void
    {
        $valid = $this->pdf();
        $this->withPdf(substr($valid, 0, -12), fn (bool $safe) => $this->assertFalse($safe));
        $this->withPdf(preg_replace('/startxref\n\d+/', "startxref\n999999", $valid), fn (bool $safe) => $this->assertFalse($safe));
    }

    public function test_rejects_escaped_active_action_inside_compressed_object(): void
    {
        $this->withPdf($this->compressedCatalogPdf(), fn (bool $safe) => $this->assertFalse($safe));
    }

    public function test_rejects_embedded_file_trees(): void
    {
        $pdf = $this->pdf('/Names << /EmbeddedFiles << /Names [] >> >>');
        $this->withPdf($pdf, fn (bool $safe) => $this->assertFalse($safe));
    }

    public function test_rejects_non_navigation_action_types(): void
    {
        $pdf = $this->pdf('/Metadata << /A << /S /ResetForm >> >>');
        $this->withPdf($pdf, fn (bool $safe) => $this->assertFalse($safe));
    }
}
