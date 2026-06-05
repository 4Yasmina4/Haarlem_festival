<?php
namespace App\Repositories\User;

use App\Framework\Repository;
use App\Models\User;
use App\Enums\UserRole;
use App\Enums\AlphabeticalSortDirection;

use DateTimeImmutable;
use PDO;

class UserRepository extends Repository implements IUserRepository
{
    public function findByEmail(string $email): ?User
    {
        $stmt = $this->connection->prepare(
            "SELECT * FROM User WHERE email = :email"
        );

        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        return $this->mapRowToUserObject($row);
    }

    // Methode die alle gebruikers ophaalt
    public function getAllUsers(?UserRole $filterUserRole = null, AlphabeticalSortDirection $alphabeticalSortDirection = AlphabeticalSortDirection::ASC, string $searchQuery = '' ): array 
    {
        // Bouw de SQL-queryvoorwaarden en filterparameters.
        [$sqlQueryConditions, $filterParameters] = $this->buildUserFilterConditions($filterUserRole, $searchQuery);

        // Bouw en voer de SQL‑query uit op basis van de filters en de zoekopdracht
        $sqlQuery = $this->buildFilteredUserSqlQuery($sqlQueryConditions, $alphabeticalSortDirection);

        // SQL-query voorbereiden en uitvoeren
        $stmt = $this->connection->prepare($sqlQuery);
        $stmt->execute($filterParameters);
       
        // Haal alle rijen op als associatieve arrays
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Array om User-objecten in op te slaan
        $users = [];

        // Elke databaserij wordt omgezet naar een User‑object en vervolgens aan de lijst toegevoegd
        foreach ($rows as $row)
        {
            $users[] = $this->mapRowToUserObject($row);
        }

        // Lijst met User-objecten teruggeven
        return $users;
    }

    // Methode die één specifieke gebruiker ophaalt op basis van de userId
    public function getUserByUserId(int $userId): ?User
    {
        // SQL-query die 1 gebruiker ophaalt op basis van userId
        $stmt = $this->connection->prepare("SELECT * FROM User WHERE userId = :userId");
        
        // Voer de bovenstaande SQL-query uit en vul ':userId' in met de waarde van $userId
        $stmt->execute(['userId' => $userId]);

        // 1 rij uit de database ophalen als een associatieve array
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Geen gebruiker gevonden
        if (!$row)
        {
            return null;
        }

        // Zet de opgehaalde databaserij om naar een User‑object
        return $this->mapRowToUserObject($row);
    }

    // Methode die een gebruiker aanmaakt
    public function createUser(User $user): int
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO User (userRole, email, username, passwordHash, firstName, lastName, address, phoneNumber, registrationDate, emailVerified)
             VALUES (:role, :email, :username, :password, :firstName, :lastName, :address, :phone, :registrationDate, :verified)"
        );

        $stmt->execute([
            'role' => $user->getUserRole()->value,
            'email' => $user->getEmail(),
            'username' => $user->getUserName(),
            'password' => $user->getPasswordHash(),
            'firstName' => $user->getFirstName(),
            'lastName' => $user->getLastName(),
            'address' => $user->getAddress(),
            'phone' => $user->getPhoneNumber(),
            'registrationDate' => $user->getRegistrationDate()->format('Y-m-d H:i:s'),
            'verified' => $user->isEmailVerified() ? 1 : 0,
        ]);

        return $this->connection->lastInsertId();
    }

    // Methode die een gebruiker verwijderd op basis van de userId
    public function deleteUser(int $userId): void
    {
        // ':userId' is een placeholder, voorkomt SQL-injectie
        $stmt = $this->connection->prepare("DELETE FROM User WHERE userId = :userId");

        // Voert de bovenstaande SQL-query uit en vult ':userId' met de waarde van $userId;
        $stmt->execute(['userId' => $userId]);
    }

    // Methode die de gegevens van een gebruiker wijzigd op basis van de userId
    public function updateUser(User $user): void
    {
        $stmt = $this->connection->prepare("UPDATE User
                                            SET userRole = :role, email = :email, username = :username, passwordHash = :password, firstName = :firstName, 
                                                lastName = :lastName, address = :address, phoneNumber = :phone, emailVerified = :emailVerified, profilePictureUrl = :profilePictureUrl 
                                            WHERE userId = :userId");

        // Voert de bovenstaande SQL-query uit en vult alle placeholders met de gebruikersgegevens
        $stmt->execute(['userId' => $user->getUserId(), 'role' => $user->getUserRole()->value, 'email' => $user->getEmail(), 'username' => $user->getUserName(),
                        'password' => $user->getPasswordHash(), 'firstName' => $user->getFirstName(), 'lastName' => $user->getLastName(), 'address' => $user->getAddress(),
                        'phone' => $user->getPhoneNumber(), 'emailVerified' => $user->isEmailVerified() ? 1 : 0, 'profilePictureUrl' => $user->getProfilePictureUrl()]);
    }


    // Helper Methods //
    // Zet een nullable DateTime string om naar een DateTimeImmutable object
    // PHP zet niet automatisch DateTime string uit de database om naar een DateTimeImmutable
    private function parseDateTime(?string $dateTimeString): DateTimeImmutable
    {
        if (!$dateTimeString)
        {
            // Als de waarde null of leeg is, retourneer dan de huidige datum en tijd als standaardwaarde
            return new DateTimeImmutable();
        } else {
            // Zet de DateTime string om naar een DateTimeImmutable object
            return new DateTimeImmutable($dateTimeString);
        }
    }

    // Method die User-objects aanmaakt op basis van de opgehaalde databasegegevens
    private function mapRowToUserObject(array $row): User
    {
        return new User(
            (int)$row['userId'],
            UserRole::from($row['userRole']),
            $row['email'],
            $row['username'],
            $row['passwordHash'],
            $row['firstName'],
            $row['lastName'],
            $row['address'] ?? '',
            $row['phoneNumber'] ?? '',
            $this->parseDateTime($row['registrationDate'] ?? null),
            (bool)$row['emailVerified'],
            $row['profilePictureUrl'] ?? '',
            $row['passwordResetToken'] ?? '',
            $this->parseDateTime($row['passwordResetExpiration'] ?? null)
        );
    }

    // Helper methode die de WHERE-voorwaarden en filterparameters opbouwt
    private function buildUserFilterConditions(?UserRole $filterUserRole, string $searchQuery): array 
    {
        // Lege lijst om de filterwaarden in op te slaan
        $filterParameters = [];
        // Lege lijst om de voorwaarden van de SQL-query in op te slaan
        $sqlQureyConditions = [];

        // Controleer of er een filter voor gebruikersrollen is geselecteerd
        if ($filterUserRole !== null)
        {
            // Voeg de voorwaarde voor de gebruikersrol toe aan de lijst met SQL-queryvoorwaarden
            $sqlQureyConditions[] = "userRole = :userRole";
            // Sla de gebruikersrolwaarde op
            $filterParameters['userRole'] = $filterUserRole->value;
        }

        // Controleer of er iets in de zoekbalk is getypt
        if ($searchQuery !== '')
        {
            // Zoeken op voornaam, achternaam en e-mailadres
            $sqlQureyConditions[] = " (firstName LIKE :search OR lastName LIKE :search OR email LIKE :search)";
            // Voeg % toe rond de zoekterm om ook gedeeltelijke overeenkomsten te vinden ("Jo" vindt "John")           
            $filterParameters['search'] = '%' . $searchQuery . '%';
        }

        // Retourneer zowel de voorwaarden als de filterparameters
        return [$sqlQureyConditions, $filterParameters];
    }

    // Helper methode die de volledige SQL-qury opbouwt 
    private function buildFilteredUserSqlQuery(array $sqlQureyConditions, AlphabeticalSortDirection $alphabeticalSortDirection): string 
    {
        // Basis SQL-query zonder WHERE-voorwaarde
        $baseSqlQuery = "SELECT * FROM User";

        // Als er voorwaarden zijn, voeg deze dan toe met een AND-voorwaarde en voeg ze toe aan de query.
        if (!empty($sqlQureyConditions))
        {
            $baseSqlQuery .= " WHERE " . implode(" AND ", $sqlQureyConditions);
        }

        // Sorteer de resultaten op achternaam (A-Z of Z-A)
        $baseSqlQuery .= " ORDER BY lastName {$alphabeticalSortDirection->value}";

        return $baseSqlQuery;
    }


}