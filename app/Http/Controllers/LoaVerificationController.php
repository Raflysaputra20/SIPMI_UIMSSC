<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\QrCodeService;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LoaVerificationController extends Controller
{
    /**
     * Public verification endpoint for Letter of Acceptance (via QR code scan).
     */
    public function verify(string $hash): View
    {
        $application = Application::where('loa_hash', $hash)
            ->orWhere('loa_token', $hash)
            ->with(['studyProgram', 'academicPeriod', 'user'])
            ->first();

        $isValid = $application && $application->isAccepted();

        return view('pages.loa-verification', compact('application', 'isValid', 'hash'));
    }

    /**
     * Alias method for verifyLoa with token parameter.
     */
    public function verifyLoa(string $token): View
    {
        return $this->verify($token);
    }

    /**
     * Public PDF download from verification page for embassies / authorities.
     */
    public function downloadPdf(string $hash): Response
    {
        $application = Application::where('loa_hash', $hash)
            ->orWhere('loa_token', $hash)
            ->firstOrFail();

        if (! $application->isAccepted()) {
            abort(403, 'Document is not authorized or application has not been accepted.');
        }

        $application->ensureLoaDetails();
        $qrCodeDataUri = QrCodeService::generateDataUri(route('public.loa.verify', $application->loa_hash));
        $period = $application->academicPeriod;

        $pdf = Pdf::loadView('pdf.loa', compact('application', 'period', 'qrCodeDataUri'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('Letter_of_Acceptance_'.$application->application_number.'.pdf');
    }
}
