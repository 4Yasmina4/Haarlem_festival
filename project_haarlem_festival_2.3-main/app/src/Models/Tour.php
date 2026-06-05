<?php
namespace App\Models;

use App\Models\TourLanguage;
use App\Models\Guide;
use App\Models\TimeSlot;

use DateTime;

class Tour
{
    private ?int $tourId;
    private DateTime $tourDate;
    private TourLanguage $tourLanguage;
    private Guide $guide;
    private TimeSlot $timeSlot;
    private float $regularPrice;
    private float $familyPrice;
    private int $numberOfSeats;
    private string $restrictions;

    public function __construct(?int $tourId, DateTime $tourDate, TourLanguage $tourLanguage, Guide $guide, TimeSlot $timeSlot, 
                                float $regularPrice, float $familyPrice, int $numberOfSeats, string $restrictions)
    {
        $this->tourId = $tourId;
        $this->tourDate = $tourDate;
        $this->tourLanguage = $tourLanguage;
        $this->guide = $guide;
        $this->timeSlot = $timeSlot;
        $this->regularPrice = $regularPrice;
        $this->familyPrice = $familyPrice;
        $this->numberOfSeats = $numberOfSeats;
        $this->restrictions = $restrictions;
    }

    // Getters
    public function getTourId(): ?int 
    {
        return $this->tourId;
    }

    public function getTourDate(): DateTime
    {
        return $this->tourDate;
    }

    public function getTourLanguage(): TourLanguage 
    {
        return $this->tourLanguage;
    }

    public function getGuide(): Guide 
    {
        return $this->guide;
    }

    public function getTimeSlot(): TimeSlot 
    {
        return $this->timeSlot;
    }

    public function getRegularPrice(): float 
    {
        return $this->regularPrice;
    }

    public function getFamilyPrice(): float 
    {
        return $this->familyPrice;
    }

    public function getNumberOfSeats(): int 
    {
        return $this->numberOfSeats;
    }

    public function getRestrictions(): string 
    {
        return $this->restrictions;
    }
}