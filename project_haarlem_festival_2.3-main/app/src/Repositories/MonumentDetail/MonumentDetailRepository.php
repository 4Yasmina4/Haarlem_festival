<?php
namespace App\Repositories\MonumentDetail;

use App\Models\MonumentDetail;
use App\Framework\Repository;
use App\Repositories\MonumentDetail\IMonumentDetailRepository;
use App\Services\Monument\IMonumentService;
use PDO;

class MonumentDetailRepository extends Repository implements IMonumentDetailRepository
{
    private IMonumentService $monumentService;

    public function __construct(IMonumentService $monumentService)
    {
        parent::__construct();

        $this->monumentService = $monumentService;
    }

    // Methode die één specifieke monumentdetail ophaald op basis van de monumentId
    public function getMonumentDetailByMonumentId(int $monumentId): ?MonumentDetail
    {
        // SQL-query die 1 monumentdetail ophaalt op basis van monumentId
        $stmt = $this->connection->prepare("SELECT * FROM MonumentDetail WHERE monument_id = :monument_id");
        
        // Voer de bovenstaande SQL-query uit en vul ':monument_id' in met de waarde van $monumentId
        $stmt->execute(['monument_id' => $monumentId]);

        // 1 rij uit de database ophalen als een associatieve array
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Geen monument detail gevonden
        if (!$row)
        {
            return null;
        }

        // Converteer de opgehaalde database-rij naar een MonumentDetail-object
        return $this->mapRowToMonumentDetailObject($row);

    }

    // Hulpmethodes //
    // Hulpmethode die een database rij omzet naar een MonumentDetail object
    private function mapRowToMonumentDetailObject(array $row): MonumentDetail
    {
        return new MonumentDetail(
            (int)$row['monument_detail_id'],
            $this->monumentService->getMonumentByMonumentId((int)$row['monument_id']),
            $row['hero_image_url'],
            $row['intro_title'],
            $row['intro_text'],
            $row['detail_image_url'],
            $row['location_text'],
            $row['opening_hours'],
            $row['accessibility'],
            $row['entry_info'],
            $row['map_description'],
            $row['map_image_url']
        );
    }
}