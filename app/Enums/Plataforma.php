<?php

namespace App\Enums;

enum Plataforma: string
{
    case NES = 'NES';
    case SNES = 'SNES';
    case MEGADRIVE = 'MEGADRIVE';
    case GAMEBOY = 'GAMEBOY';
    case N64 = 'N64';
    case PLAYSTATION = 'PLAYSTATION';

    public function prefix(): string
    {
        return match ($this) {
            Plataforma::NES => 'NES',
            Plataforma::SNES => 'SNES',
            Plataforma::MEGADRIVE => 'MD',
            Plataforma::GAMEBOY => 'GB',
            Plataforma::N64 => 'N64',
            Plataforma::PLAYSTATION => 'PS',
        };
    }
}
