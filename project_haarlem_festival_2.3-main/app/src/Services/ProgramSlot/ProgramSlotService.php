<?php
namespace App\Services\ProgramSlot;

use App\Repositories\ProgramSlot\IProgramSlotRepository;
use App\Repositories\Event\IEventRepository;
use App\ViewModels\Home\ProgramSlotViewModelMapper;

class ProgramSlotService implements IProgramSlotService
{
    private IProgramSlotRepository $programSlotRepository;
    private IEventRepository $eventRepository;
    private ProgramSlotViewModelMapper $programSlotViewModelMapper;

    public function __construct(IProgramSlotRepository $programSlotRepository, IEventRepository $eventRepository, ProgramSlotViewModelMapper $programSlotViewModelMapper) 
    {
        $this->programSlotRepository = $programSlotRepository;
        $this->eventRepository = $eventRepository;
        $this->programSlotViewModelMapper = $programSlotViewModelMapper;
    }

    /**
     * ProgramSlots en Events omzetten naar agenda-viewmodels
     * 
     * @return array ProgramSlotViewModel[]
     */
    public function getAgendaViewModels(): array
    {
        // Alle programslots ophalen
        $programSlots = $this->programSlotRepository->getAllProgramSlots();
        $viewModels = [];

        // ProgramSlots en Events omzetten naar agenda-viewmodels
        foreach ($programSlots as $programSlot)
        {
            $event = $this->eventRepository->getByEventId($programSlot->getEventId());
            $viewModels[] = $this->programSlotViewModelMapper->mapToProgramSlotViewModel($programSlot, $event);
        }

        return $viewModels;
    }
}