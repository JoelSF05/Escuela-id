<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificateSimulationController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        $courses = config('learning.courses');
        $data = $request->validate([
            'recipient' => ['required', 'string', 'max:120'],
            'reason' => ['required', 'string', 'max:400'],
            'course_title' => ['required', 'string', 'max:160', Rule::in(array_column($courses, 'title'))],
        ]);

        $course = collect($courses)->firstWhere('title', $data['course_title']);

        if (! is_array($course)) {
            throw ValidationException::withMessages([
                'course_title' => 'Selecciona un curso válido.',
            ]);
        }

        $logoContents = file_get_contents(public_path('images/integridad-logo.png'));

        if ($logoContents === false) {
            throw new \RuntimeException('No se pudo leer el logo de la Escuela de Liderazgo.');
        }

        $patternContents = file_get_contents(public_path('images/certificate-background.svg'));

        if ($patternContents === false) {
            throw new \RuntimeException('No se pudo leer el patrón de fondo del certificado.');
        }

        $sidebarPatternContents = file_get_contents(public_path('images/certificate-sidebar.svg'));

        if ($sidebarPatternContents === false) {
            throw new \RuntimeException('No se pudo leer el patrón de la franja del certificado.');
        }

        $pdf = new Dompdf();
        $pdf->loadHtml(view('certificates.simulation', [
            'recipient' => $data['recipient'],
            'reason' => $data['reason'],
            'course' => $course,
            'date' => Carbon::now('America/Lima')->locale('es')->translatedFormat('j \d\e F \d\e Y'),
            'logo' => 'data:image/png;base64,'.base64_encode($logoContents),
            'pattern' => 'data:image/svg+xml;base64,'.base64_encode($patternContents),
            'sidebarPattern' => 'data:image/svg+xml;base64,'.base64_encode($sidebarPatternContents),
        ])->render(), 'UTF-8');
        $pdf->setPaper('A4', 'landscape');
        $pdf->render();
        $contents = $pdf->output();

        return response()->streamDownload(
            static function () use ($contents): void {
                echo $contents;
            },
            'certificado-simulacion.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }
}
