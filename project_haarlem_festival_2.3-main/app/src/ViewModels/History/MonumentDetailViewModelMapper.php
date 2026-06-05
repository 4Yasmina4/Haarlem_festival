<?php
namespace App\ViewModels\History;

use App\Models\MonumentDetail;

class MonumentDetailViewModelMapper
{
    /**
     * Zet een MonumentDetail om naar een MonumentDetailViewModel
     * @param MonumentDetail $monumentDetail
     * @return MonumentDetailViewModel
     */
    public function mapToMonumentDetailViewModel(MonumentDetail $monumentDetail): MonumentDetailViewModel
    {
        return new MonumentDetailViewModel($monumentDetail);
    }
}