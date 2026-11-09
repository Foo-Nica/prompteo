<?php

namespace App\Enums;

enum AccessTier: string
{
    case Trial = 'trial';
    case Subscriber = 'subscriber';
    case Free = 'free';

    /**
     * Trial and subscription unlock bracket filling, advice, tool and command.
     */
    public function hasFullAccess(): bool
    {
        return $this !== self::Free;
    }
}
