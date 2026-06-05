<?php
namespace App\Services\ProgramSlot;

interface IProgramSlotService{
    // Geeft lijst van ProgramSlotViewModels terug
    public function getAgendaViewModels(): array;
}