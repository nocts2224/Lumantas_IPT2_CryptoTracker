<?php

namespace App\Mail;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TransactionRecorded extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Transaction $transaction)
    {
    }

    public function envelope(): Envelope
    {
        $action = $this->transaction->type === 'buy' ? 'Buy' : 'Sell';
        return new Envelope(
            subject: "{$action} confirmation: {$this->transaction->coin->symbol}",
        );
    }

    public function content(): Content
    {
        return new Content(
    markdown: 'emails.transaction-recorded',
    with: ['transaction' => $this->transaction],
);
    }
}
