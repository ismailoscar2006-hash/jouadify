<?php

namespace App\Enums;

enum FlowType: string
{
    case Entry = 'entry';
    case Exit = 'exit';
    case Transfer = 'transfer';

    public function label(): string
    {
        return match ($this) {
            self::Entry => __('Entry'),
            self::Exit => __('Exit'),
            self::Transfer => __('Transfer'),
        };
    }

    public function affectsStock(): bool
    {
        return $this !== self::Transfer;
    }
}
