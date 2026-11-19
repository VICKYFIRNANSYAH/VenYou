<?php

namespace App\Exceptions;

use RuntimeException;

/** Dilempar saat slot yang dipilih sudah dipesan orang lain atau tidak valid. */
class SlotUnavailableException extends RuntimeException
{
    public function __construct(string $message = 'Maaf, slot yang kamu pilih baru saja dipesan orang lain. Silakan pilih jam lain.')
    {
        parent::__construct($message);
    }
}
