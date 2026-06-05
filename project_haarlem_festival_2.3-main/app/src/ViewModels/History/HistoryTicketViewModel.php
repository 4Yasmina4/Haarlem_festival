<?php
namespace App\ViewModels\History;

use App\Models\Tour;
class HistoryTicketViewModel 
{
    private array $tours;

    public function __construct(array $tours)
    {
        $this->tours = $tours;
    }

    // Getters
    public function getTours(): array 
    {
        return $this->tours;
    }

    // Formatted getters
    public function getAvailableDates(): array 
    {
        $availableDates = [];
        foreach ($this->tours as $tour)
        {
            $availableDateValue = $tour->getTourDate()->format('Y-m-d');
            $availableDateLabelDropDown = $tour->getTourDate()->format('l d F');

            // Alleen toevoegen als datum niet in de lijst staat
            if (!array_key_exists($availableDateValue, $availableDates))
            {
                $availableDates[$availableDateValue] = $availableDateLabelDropDown;
            }
        }

        return $availableDates;
    }

    public function getAvailableTimes(): array 
    {
        $availableTimes = [];
        foreach ($this->tours as $tour)
        {
            $availableTime = $tour->getTimeSlot()->getStartTime()->format('H:i');

            // Alleen toevoegen als tijd niet in de lijst staat
            if (!in_array($availableTime, $availableTimes))
            {
                $availableTimes[] = $availableTime;
            }
        }  

        return $availableTimes;
    }

    public function getAvailableLanguages(): array 
    {
        $availableLanguages = [];
        foreach ($this->tours as $tour)
        {
            $availableLanguage = $tour->getTourLanguage()->getTourLanguageName();

            // Alleen toevoegen als de taal niet in de lijst staat
            if (!in_array($availableLanguage, $availableLanguages))
            {
                $availableLanguages[] = $availableLanguage;
            }
        }  

        return $availableLanguages;
    }

    public function getFormattedRegularPrice(): string 
    {
        return '€' . number_format($this->tours[0]->getRegularPrice(), 2);
    }

     public function getFormattedFamilyPrice(): string 
    {
        return '€' . number_format($this->tours[0]->getFamilyPrice(), 2);
    }
}