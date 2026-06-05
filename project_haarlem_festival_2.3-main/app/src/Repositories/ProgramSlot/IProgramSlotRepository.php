<?php
namespace App\Repositories\ProgramSlot;

interface IProgramSlotRepository{
    // Alle program slots ophalen
    public function getAllProgramSlots(): array;
}