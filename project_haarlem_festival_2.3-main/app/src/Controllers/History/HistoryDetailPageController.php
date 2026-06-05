<?php
namespace App\Controllers\History;

use App\Services\Monument\IMonumentService;
use App\Services\MonumentDetail\IMonumentDetailService;
use App\ViewModels\History\MonumentDetailViewModelMapper;

class HistoryDetailPageController
{
    private IMonumentService $monumentService;
    private IMonumentDetailService $monumentDetailService;
    private MonumentDetailViewModelMapper $monumentDetailViewModelMapper;

    public function __construct(IMonumentService $monumentService, IMonumentDetailService $monumentDetailService, MonumentDetailViewModelMapper $monumentDetailViewModelMapper)
    {
        $this->monumentService = $monumentService;
        $this->monumentDetailService = $monumentDetailService;
        $this->monumentDetailViewModelMapper = $monumentDetailViewModelMapper;
    }

    public function showDetailPage(int $monumentId)
    {
        // MonumentDetail ophalen
        $monumentDetail = $this->monumentDetailService->getMonumentDetailByMonumentId($monumentId);

        // Mappen naar MonumentDetailViewModel
        $monumentDetailViewModel = $this->monumentDetailViewModelMapper->mapToMonumentDetailViewModel($monumentDetail);

        // Css map en pagina instellen
        $folder = 'history';
        $page = 'detailpage';

        // View instellen op basis van monumentId
        if ($monumentId === 1)
        {
            $view = __DIR__ . '/../../Views/history/detailpage-st-bavochurch.php';
        } else if ($monumentId === 4) {
            $view = __DIR__ . '/../../Views/history/detailpage-proveniershof.php';
        }
        
        include __DIR__ . '/../../Views/partials/main.php';
        
    }
}