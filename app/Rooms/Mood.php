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
            self::Laugh => 'Make us laugh',
            self::Scare => 'Scare us',
            self::Guess => 'Keep us guessing',
            self::Explode => 'Blow things up',
            self::Romance => 'Something romantic',
            self::Family => 'Kids are watching',
            self::Learn => 'Teach us something',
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
