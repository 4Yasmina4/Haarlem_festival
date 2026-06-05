<?php
namespace App\ViewModels\Home;

use App\Models\ProgramSlot;
use App\Models\Event;

class ProgramSlotViewModelMapper
{
    /**
     * Zet een ProgramSlot om naar een ProgramSlotViewModel
     * @param ProgramSlot $programSlot
     * @param Event $event
     * @return ProgramSlotViewModel
     */
    public function mapToProgramSlotViewModel(ProgramSlot $programSlot, Event $event): ProgramSlotViewModel
    {
        return new ProgramSlotViewModel(
            $programSlot,
            $event
        );
    }
}