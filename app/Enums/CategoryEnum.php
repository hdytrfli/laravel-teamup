<?php

namespace App\Enums;

enum CategoryEnum: string
{
  case SMALL_BALLS = 'small_balls';
  case BIG_BALLS = 'big_balls';
  case ATHLETICS = 'athletics';
  case COMBAT = 'combat';
  case WATER = 'water';
  case MOTOR = 'motor';
  case EXTREME = 'extreme';

  /**
   * Get the label for the category.
   */
  public function label(): string
  {
    return match ($this) {
      self::SMALL_BALLS => 'Small Balls',
      self::BIG_BALLS => 'Big Balls',
      self::ATHLETICS => 'Athletics',
      self::COMBAT => 'Combat Sports',
      self::WATER => 'Water Sports',
      self::MOTOR => 'Motor Sports',
      self::EXTREME => 'Extreme Sports',
    };
  }

  /**
   * Get the description for the category.
   */
  public function description(): string
  {
    return match ($this) {
      self::SMALL_BALLS => 'Sports involving small balls like tennis, badminton, etc.',
      self::BIG_BALLS => 'Sports involving big balls like football, basketball, etc.',
      self::ATHLETICS => 'Track and field events and running sports.',
      self::COMBAT => 'Martial arts and fighting sports.',
      self::WATER => 'Sports played in or on water.',
      self::MOTOR => 'Racing and motor sports.',
      self::EXTREME => 'High-risk adventure sports.',
    };
  }
}
