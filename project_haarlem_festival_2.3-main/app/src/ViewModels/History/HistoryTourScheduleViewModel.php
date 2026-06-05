<?php
namespace App\ViewModels\History;

use App\Models\Tour;
use DateTime;

class HistoryTourScheduleViewModel 
{
    private Tour $tour;

    public function __construct(Tour $tour)
    {
        $this->tour = $tour;
    }

    // Getters
    public function getTour(): Tour
    {
        return $this->tour;
    }

    public function getTourLanguage(): string 
    {
        return $this->tour->getTourLanguage()->getTourLanguageName();
    }

    public function getGuideName(): string 
    {
        return $this->tour->getGuide()->getGuideName();
    }

    public function getRegularPrice(): float 
    {
        return $this->tour->getRegularPrice();
    }

    public function getFamilyPrice(): float 
    {
        return $this->tour->getFamilyPrice();
    }

    public function getNumberOfSeats(): int 
    {
        return $this->tour->getNumberOfSeats();
    }

    public function getRestrictions(): string 
    {
        return $this->tour->getRestrictions();
    }


    // Formatted getters //
    public function getFormattedDate(): string 
    {
        return $this->tour->getTourDate()->format('Y-m-d');
    }

    public function getFormattedDay(): string 
    {
        return $this->tour->getTourDate()->format('l');
    }

    public function getFormattedTime(): string 
    {
        return $this->tour->getTimeSlot()->getStartTime()->format('H:i');
    }

    public function getFormattedRegularPrice(): string 
    {
        return number_format($this->tour->getRegularPrice(), 2);
    }

    public function getFormattedFamilyPrice(): string 
    {
        return number_format($this->tour->getFamilyPrice(), 2);
    }

    public function splitRestrictions(string $restrictionText): array 
    {
        // Tekst opsplitsen op punten
        $restrictionTextParts = explode('.', $restrictionText);
        $filteredParts = [];

        foreach ($restrictionTextParts as $restrictionTextPart)
        {
            // Trim verwijdert lege spaties en lege tekens aan het begin/ einde van een string
            $filteredPart = trim($restrictionTextPart);

            // Alleen niet-lege text onderdelen toevoegen
            if ($filteredPart !== '')
            {
                $filteredParts[] = htmlspecialchars($filteredPart);
            }
        }

        return $filteredParts;
    }

    public function getFormattedRestrictions(): string 
    {
        // Restrictions ophalen en opschonen
        $restrictionTextParts = $this->splitRestrictions($this->tour->getRestrictions());
        
        // Niets tonen als er geen restrictions
        if (empty($restrictionTextParts))
        {
            return '';
        }

        // Eerste deel vetgedrukt tonen
        $firstTextPart = array_shift($restrictionTextParts);
        $restTextPart = implode(' • ', $restrictionTextParts);

        return "<strong>{$firstTextPart}</strong><br><em>{$restTextPart}</em>";
    }

    public function getFormattedTimeSlot(): string 
    {
        $startTimeSlot = $this->tour->getTimeSlot()->getStartTime()->format('H:i');
        $endTimeSlot = $this->tour->getTimeSlot()->getEndTime()->format('H:i');
        return $startTimeSlot . '-' . $endTimeSlot;
    }
}