<?php

namespace App\Mail;

use App\Models\Application;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdmissionAnnouncementMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Application $application)
    {
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $statusText = $this->application->isAccepted() ? 'DITERIMA / ACCEPTED' : 'PENGUMUMAN SELEKSI';

        return new Envelope(
            subject: 'Hasil Seleksi Pendaftaran Mahasiswa Internasional UINSSC ['.$statusText.']',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.admission-announcement',
        );
    }

    /**
     * Get the attachments for the message (LoA PDF attached if accepted).
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        if ($this->application->isAccepted()) {
            $this->application->ensureLoaDetails();
            $qrCodeDataUri = QrCodeService::generateDataUri(route('public.loa.verify', $this->application->loa_hash));
            $period = $this->application->academicPeriod;

            $pdf = Pdf::loadView('pdf.loa', [
                'application' => $this->application,
                'period' => $period,
                'qrCodeDataUri' => $qrCodeDataUri,
            ])->setPaper('a4', 'portrait');

            return [
                Attachment::fromData(fn () => $pdf->output(), 'Letter_of_Acceptance_'.$this->application->application_number.'.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
