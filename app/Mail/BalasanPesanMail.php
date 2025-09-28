<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BalasanPesanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nama;
    public $balasan;

    public function __construct($nama, $balasan)
    {
        $this->nama = $nama;
        $this->balasan = $balasan;
    }

    public function build()
    {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
                    ->subject('Balasan Pesan dari Yayasan Permata Batulicin')
                    ->view('emails.balasan') // pastikan view ini ada
                    ->with([
                        'nama' => $this->nama,
                        'balasan' => $this->balasan,
                    ]);
    }
}
