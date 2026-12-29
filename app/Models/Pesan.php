<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'pesan';

    protected $guarded = ['id'];

    /**
     * Tautan balasan siap pakai: email (mailto), Gmail web, dan WhatsApp (bila ada nomor).
     * Subjek, salam, dan kutipan pesan terisi otomatis sehingga admin tidak perlu menyalin apa pun.
     */
    public function replyLinks(string $adminName = 'Admin', string $siteName = 'Islamic School Center'): array
    {
        $subject = 'Re: ' . $this->subject;
        $quote = collect(preg_split('/\R/', \Illuminate\Support\Str::limit((string) $this->message, 500)))
            ->map(fn ($line) => '> ' . $line)->implode("\n");
        $body = "Assalamu'alaikum warahmatullahi wabarakatuh,\n\nBapak/Ibu {$this->name}, terima kasih telah menghubungi {$siteName}.\n\n\n\nWassalamu'alaikum warahmatullahi wabarakatuh,\n{$adminName}\n{$siteName}\n\n---\nPesan Anda ({$this->created_at->translatedFormat('d F Y, H:i')}):\n{$quote}";

        $links = [
            'mailto' => 'mailto:' . $this->email . '?subject=' . rawurlencode($subject) . '&body=' . rawurlencode($body),
            'gmail' => 'https://mail.google.com/mail/?view=cm&fs=1&to=' . rawurlencode((string) $this->email) . '&su=' . rawurlencode($subject) . '&body=' . rawurlencode($body),
            'whatsapp' => null,
        ];

        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if (strlen($digits) >= 8) {
            if (str_starts_with($digits, '0')) {
                $digits = '62' . substr($digits, 1);
            }
            $links['whatsapp'] = 'https://wa.me/' . $digits . '?text=' . rawurlencode("Assalamu'alaikum Bapak/Ibu {$this->name}, kami dari {$siteName} menindaklanjuti pesan Anda: \"{$this->subject}\".");
        }

        return $links;
    }

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }
}
