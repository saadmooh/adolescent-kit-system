<?php

namespace App\Mail;

use App\Models\SurveyResponse;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SurveyResponseSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public SurveyResponse $response,
        public array $questions
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'مشاركة جديدة في استبيان ولاية أدرار — ' . $this->response->commune_name . ' (' . $this->response->reference_code . ')',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.survey_response',
        );
    }
}
