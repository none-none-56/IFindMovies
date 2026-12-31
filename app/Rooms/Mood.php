<?php

namespace App\Rooms;

enum Mood: string
{
    case Laugh = 'laugh';
    case Scare = 'scare';
    case Guess = 'guess';
    case Explode = 'explode';
    case Romance = 'romance';
    case Family = 'family';
    case Learn = 'learn';

    public function label(): string
    {
        return match ($this) {
            self::Laugh => 'to laugh',
            self::Scare => 'to be scared',
            self::Guess => 'to be kept guessing',
            self::Explode => 'explosions',
            self::Romance => 'romance',
            self::Family => 'something for the kids',
            self::Learn => 'to learn something',
        };
    }

    /** TMDB genre ids. A movie needs one of them. */
    public function genres(): string
    {
        return match ($this) {
            self::Laugh => '35',
            self::Scare => '27',
            self::Guess => '53|9648',
            self::Explode => '28',
            self::Romance => '10749',
            self::Family => '10751',
            self::Learn => '99',
        };
    }
}
