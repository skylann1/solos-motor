<?php

// namespace App\Mail;

// use App\Models\Costumer;
// use Illuminate\Bus\Queueable;
// use Illuminate\Mail\Mailable;
// use Illuminate\Queue\SerializesModels;

// class ReservationSuccessMail extends Mailable
// {
//     use Queueable, SerializesModels;

//     public $costumer;

//     /**
//      * Create a new message instance.
//      */
//     public function __construct(Costumer $costumer)
//     {
//         $this->costumer = $costumer;
//     }

//     /**
//      * Build the message.
//      */
//     public function build()
//     {
//         return $this->subject('Reservasi Berhasil')
//                     ->view('emails.reservation_success');
//     }

    
// }


namespace App\Mail;

use App\Models\Costumer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationSuccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public $costumer;

    /**
     * Create a new message instance.
     */
    public function __construct(Costumer $costumer)
    {
        $this->costumer = $costumer;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Reservasi Berhasil')
                    ->view('emails.reservation_success');
    }
}
