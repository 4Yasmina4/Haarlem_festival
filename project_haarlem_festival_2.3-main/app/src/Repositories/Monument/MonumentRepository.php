<?php
namespace App\Repositories\Monument;

use App\Models\Monument;
use App\Framework\Repository;
use App\Repositories\Monument\IMonumentRepository;
use PDO;

class MonumentRepository extends Repository implements IMonumentRepository
{
    // Methode die alle monumenten ophaalt
    public function getAllMonuments(): array
    {
        // Voorbereiden en uitvoeren van de SQL-query om alle monumenten op te halen uit de Monument-tabel
        $stmt = $this->connection->prepare("SELECT * FROM Monument");
        $stmt->execute();

        // Haal alle rijen op als associatieve arrays (array waarbij de kolomnaam de sleutel is)
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Maak een array aan om Monument-objecten op te slaan
        $monuments = [];

        // Elke rij in de database wordt omgezet naar een Monument-object en vervolgens toegevoegd aan de lijst
        foreach ($rows as $row)
        {
            $monuments[] = $this->mapRowToMonumentObject($row);
        }

        // Retourneer een lijst met Monument-objecten
        return $monuments;

    }

    // Methode die een monument ophaald op basis van de monumentId
    public function getMonumentByMonumentId(int $monumentId): ?Monument
    {
        // SQL-query die 1 monument ophaalt op basis van monumentId
        $stmt = $this->connection->prepare("SELECT * FROM Monument WHERE monument_id = :monument_id");
        
        // Voer de bovenstaande SQL-query uit en vul ':monument_id' in met de waarde van $monumentId
        $stmt->execute(['monument_id' => $monumentId]);

        // 1 rij uit de database ophalen als een associatieve array
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Als er geen monument wordt gevonden, retourneert de functie null
        if (!$row)
        {
            return null;
        }

        // Converteer de opgehaalde database-rij naar een Monument-object met behulp van mapRowToMonumentObject
        return $this->mapRowToMonumentObject($row);

    }

    // Hulpmethodes //
    // Hulpmethode die een database rij omzet naar een Monument object
    private function mapRowToMonumentObject(array $row): Monument
    {
        return new Monument(
            (int)$row['monument_id'],
            (int)$row['monument_number'],
            $row['monument_name'],
            $row['monument_description'],
            $row['monument_location'],
            $row['monument_image_url']
        );
    }
}