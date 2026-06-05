<?php

namespace App\Repositories\Ticket;

use App\Enums\TicketType;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\Session;
use App\Repositories\Ticket\ITicketRepository;
use App\Framework\Repository;
use PDO;
use Datetime;

class TicketRepository extends Repository implements ITicketRepository{
    public function getTicketsByOrderId(int $orderId){
        $stmt = $this->connection->prepare(
            "SELECT * FROM `Ticket` WHERE orderId = :orderId"
        );

        $stmt->execute(['orderId' => $orderId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $sessions = [];

        foreach($rows as $row){
            $sessions[] = $this->mapRowToTicket($row);
        }

        return $sessions;
    }

    // Methode die alle tickets ophaalt op basis van het customerId
    public function getTicketsByCustomerId(int $customerId): array
    {
        $stmt = $this->connection->prepare(
        "SELECT * FROM `Ticket` WHERE customerId = :customerId"
        );

        $stmt->execute(['customerId' => $customerId]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $tickets = [];

        foreach ($rows as $row)
        {
            $tickets[] = $this->mapRowToTicket($row);
        }

        return $tickets;
    }

    // Methode die alle tickets ophaalt
    public function getAllTickets(): array 
    {
        // De SQL-query voorbereiden en uitvoeren
        // SQL-query om alle tickets op te halen uit de Ticket tabel
        $stmt = $this->connection->prepare("SELECT * FROM Ticket");
        $stmt->execute();
       
        // Haal alle rijen op als associatieve arrays
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Maak een array aan om Ticket objecten op te slaan
        $tickets = [];

        // Elke rij in de database wordt omgezet naar een Ticket-object en vervolgens toegevoegd aan de lijst
        foreach ($rows as $row)
        {
            $tickets[] = $this->mapRowToTicket($row);
        }

        // Retourneer een lijst met Ticket objecten
        return $tickets;
    }

    // Methode die één ticket ophaalt op basis van het ticketId
    public function getTicketByTicketId(int $ticketId): ?Ticket
    {
        // SQL-query die 1 ticket ophaalt op basis van ticketId
        $stmt = $this->connection->prepare("SELECT * FROM Ticket WHERE ticketId = :ticketId");
        
        // Voer de bovenstaande SQL-query uit en vul ':ticketId' in met de waarde van $ticketId
        $stmt->execute(['ticketId' => $ticketId]);

        // Haalt 1 rij uit de database op als een associatieve array
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Als er geen ticket wordt gevonden, retourneert de functie null.
        if (!$row)
        {
            return null;
        }

        // Converteer de opgehaalde database-rij naar een Ticket-object met behulp van de mapRowToTicket helpermethode
        return $this->mapRowToTicket($row);
    }

    public function getTicketsAndSessionsByOrderId(int $orderId){
        $stmt = $this->connection->prepare("
            SELECT 
                t.*,
                s.*
            FROM Ticket t
            JOIN `Session` s ON t.sessionId = s.sessionId
            WHERE t.orderId = ?
        ");

        $stmt->execute([$orderId]);
        $results = $stmt->fetchAll();

        $tickets = [];
        foreach ($results as $row) {
            $ticket = $this->mapRowToTicket($row);
            $session = $this->mapRowToSession($row);

            $ticket->setSession($session);

            $tickets[] = $ticket;
        }

        return $tickets;
    }

    // Helpermethodes //
    /**
     * Parseer een nullable datetime string naar een DateTime-object of null
     * 
     * @param string|null $dateTimeString is de datetime string uit de database
     * @return DateTime|null Het teruggeven van het DateTime-object of null als de string leeg is
    */
    private function parseDateTime(?string $dateTimeString): ?DateTime
    {
        if (!$dateTimeString)
        {
            // Als de waarde null of leeg is, retourneer dan null
            return null;
        }

        // Converteer de datetime string naar een DateTime
        return new DateTime($dateTimeString);
    }
        
    // Methode die Ticket-objecten aanmaakt op basis van de opgehaalde databasegegevens
    /**
     * Zet een database rij om naar een Ticket-object
     * 
     * @param array $row is de opgehaalde database rij
     * @return Ticket het aangemaakte Ticket-object
    */
    private function mapRowToTicket(array $row): Ticket
    {
        return new Ticket(
            (int)$row['ticketId'],
            (int)$row['orderId'],
            (int)$row['customerId'],
            (int)$row['sessionId'],
            TicketType::from($row['ticketType']),
            $row['qrCode'] ?? '',
            $row['price'],
            TicketStatus::from($row['ticketStatus']),
            $row['capacity'],
            $this->parseDateTime($row['scannedAt'] ?? null)
        );
    }

    private function mapRowToSession(array $row): Session
    {
        return new Session(
            (int)$row['sessionId'],
            $row['sessionName'],
            $row['description'] ?? '',
            new DateTime($row['startTime']),
            new DateTime($row['endTime']),
            $row['location'],
            (float)$row['price'],
            (int)$row['capacity'],
            (int)$row['eventId']
        );
    }

    public function createTicket(Ticket $ticket): ?int
    {
        if (empty($ticket->getQrCode())) {
        $qrCode = bin2hex(random_bytes(16));
        } else {
            $qrCode = $ticket->getQrCode();
        }

        $stmt = $this->connection->prepare(
            "INSERT INTO Ticket (orderId, customerId, sessionId, ticketType, qrCode, price, ticketStatus, capacity, scannedAt)
             VALUES (:orderId, :customerId, :sessionId, :ticketType, :qrCode, :price, :ticketStatus, :capacity, :scannedAt)"
        );

        $stmt->execute([
            'orderId' => $ticket->getOrderId(),
            'customerId' => $ticket->getCustomerId(),
            'sessionId' => $ticket->getSessionId(),
            'ticketType' => $ticket->getTicketType()->value,
            'qrCode' => $qrCode,
            'price' => $ticket->getPrice(),
            'ticketStatus' => $ticket->getTicketStatus()->value,
            'capacity' => $ticket->getCapacity(),
            'scannedAt' => $ticket->getScannedAt()?->format('Y-m-d H:i:s'),
        ]);

        return (int)$this->connection->lastInsertId();
    }

    public function getTicketByQRCode(string $qrCode): ?Ticket
    {
        $stmt = $this->connection->prepare("SELECT * FROM Ticket WHERE qrCode = :qrCode");
        
        $stmt->execute(['qrCode' => $qrCode]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row)
        {
            return null;
        }

        return $this->mapRowToTicket($row);
    }

    public function updateTicket(Ticket $ticket): void
    {
        $stmt = $this->connection->prepare(
            "UPDATE Ticket SET 
                orderId = :orderId,
                customerId = :customerId,
                sessionId = :sessionId,
                ticketType = :ticketType,
                qrCode = :qrCode,
                price = :price,
                ticketStatus = :ticketStatus,
                capacity = :capacity,
                scannedAt = :scannedAt
             WHERE ticketId = :ticketId"
        );

        $stmt->execute([
            'orderId' => $ticket->getOrderId(),
            'customerId' => $ticket->getCustomerId(),
            'sessionId' => $ticket->getSessionId(),
            'ticketType' => $ticket->getTicketType()->value,
            'qrCode' => $ticket->getQrCode(),
            'price' => $ticket->getPrice(),
            'ticketStatus' => $ticket->getTicketStatus()->value,
            'capacity' => $ticket->getCapacity(),
            'scannedAt' => $ticket->getScannedAt()?->format('Y-m-d H:i:s'),
            'ticketId' => $ticket->getTicketId()
        ]);
    }

    public function createTickets(int $orderId, array $tickets): void
    {
        if (empty($tickets)) return;

        $values = [];
        $params = [];

        foreach ($tickets as $index => $ticket) {
            if (empty($ticket->getQrCode())) {
                $qrCode = bin2hex(random_bytes(16));
            } else {
                $qrCode = $ticket->getQrCode();
            }

            $values[] = "(
                :orderId$index,
                :customerId$index,
                :sessionId$index,
                :ticketType$index,
                :qrCode$index,
                :price$index,
                :ticketStatus$index,
                :capacity$index,
                :scannedAt$index
            )";

            $params["orderId$index"] = $orderId;
            $params["customerId$index"] = $ticket->getCustomerId();
            $params["sessionId$index"] = $ticket->getSessionId();
            $params["ticketType$index"] = $ticket->getTicketType()->value;
            $params["qrCode$index"] = $qrCode;
            $params["price$index"] = $ticket->getPrice();
            $params["ticketStatus$index"] = $ticket->getTicketStatus()->value;
            $params["capacity$index"] = $ticket->getCapacity();
            $params["scannedAt$index"] = $ticket->getScannedAt()?->format('Y-m-d H:i:s');
        }

        $sql = "
            INSERT INTO Ticket 
            (orderId, customerId, sessionId, ticketType, qrCode, price, ticketStatus, capacity, scannedAt)
            VALUES " . implode(',', $values);

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
    }

    public function addTicketsToOrder(int $orderId, array $tickets)
    {
        if (empty($tickets)) {
            return; 
        }

        $ticketIds = array_map(fn($ticket) => $ticket->getTicketId(), $tickets);

        $placeholders = [];
        $params = ['orderId' => $orderId];
        foreach ($ticketIds as $index => $id) {
            $key = ':id' . $index;
            $placeholders[] = $key;
            $params[$key] = $id;
        }

        $sql = "UPDATE Ticket SET orderId = :orderId WHERE ticketId IN (" . implode(', ', $placeholders) . ")";

        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
    }

    public function getPaidTicketsByCustomerId(int $customerId): array
    {
        $stmt = $this->connection->prepare(
            "SELECT t.* FROM `Ticket` t
            JOIN `Orders` o ON t.orderId = o.orderId
            WHERE t.customerId = :customerId
            AND t.orderId IS NOT NULL
            AND o.paymentStatus = 'Paid'"
        );
        $stmt->execute(['customerId' => $customerId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $tickets = [];
        foreach ($rows as $row)
        {
            $tickets[] = $this->mapRowToTicket($row);
        }
        return $tickets;
    }
}