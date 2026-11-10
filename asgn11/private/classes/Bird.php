<?php

declare(strict_types=1);

final class Bird
{
    private static ?PDO $database = null;

    public int $id = 0;
    public string $common_name = '';
    public string $scientific_name = '';
    public string $family_name = '';
    public string $primary_habitat = '';
    public string $seasonal_status = '';
    public string $description = '';

    public static function set_database(PDO $pdo): void
    {
        self::$database = $pdo;
    }

    /** @return Bird[] */
    public static function find_all(): array
    {
        self::require_database();

        $sql = 'SELECT id, common_name, scientific_name, family_name,
                       primary_habitat, seasonal_status, description
                FROM birds
                ORDER BY common_name';

        $statement = self::$database->query($sql);
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);

        $birds = [];
        foreach ($rows as $row) {
            $birds[] = self::from_row($row);
        }

        return $birds;
    }

    public static function find_by_id(int $id): ?Bird
    {
        self::require_database();

        $sql = 'SELECT id, common_name, scientific_name, family_name,
                       primary_habitat, seasonal_status, description
                FROM birds
                WHERE id = :id';

        $statement = self::$database->prepare($sql);
        $statement->bindValue(':id', $id, PDO::PARAM_INT);
        $statement->execute();

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return self::from_row($row);
    }

    public static function count_all(): int
    {
        self::require_database();

        $statement = self::$database->query('SELECT COUNT(*) FROM birds');
        return (int) $statement->fetchColumn();
    }

    public function create(): bool
    {
        self::require_database();

        $sql = 'INSERT INTO birds
                    (common_name, scientific_name, family_name,
                     primary_habitat, seasonal_status, description)
                VALUES
                    (:common_name, :scientific_name, :family_name,
                     :primary_habitat, :seasonal_status, :description)';

        $statement = self::$database->prepare($sql);
        $this->bind_bird_values($statement);

        $result = $statement->execute();

        if ($result) {
            // MySQL creates the new primary-key value. Store it back on this object
            // so the page can redirect to or display the newly created bird.
            $this->id = (int) self::$database->lastInsertId();
        }

        return $result;
    }

    public function update(): bool
    {
        self::require_database();

        $sql = 'UPDATE birds
                SET common_name = :common_name,
                    scientific_name = :scientific_name,
                    family_name = :family_name,
                    primary_habitat = :primary_habitat,
                    seasonal_status = :seasonal_status,
                    description = :description
                WHERE id = :id';

        $statement = self::$database->prepare($sql);
        $this->bind_bird_values($statement);

        // The WHERE clause must use the actual bird ID so only this row is updated.
        $statement->bindValue(':id', $this->id, PDO::PARAM_INT);

        return $statement->execute();
    }

    public function delete(): bool
    {
        self::require_database();

        $sql = 'DELETE FROM birds WHERE id = :id';

        $statement = self::$database->prepare($sql);
        $statement->bindValue(':id', $this->id, PDO::PARAM_INT);

        return $statement->execute();
    }

    private static function from_row(array $row): Bird
    {
        $bird = new self();
        $bird->id = (int) $row['id'];
        $bird->common_name = (string) $row['common_name'];
        $bird->scientific_name = (string) $row['scientific_name'];
        $bird->family_name = (string) $row['family_name'];
        $bird->primary_habitat = (string) $row['primary_habitat'];
        $bird->seasonal_status = (string) $row['seasonal_status'];
        $bird->description = (string) $row['description'];

        return $bird;
    }

    private function bind_bird_values(PDOStatement $statement): void
    {
        // create() and update() use the same six bird fields. Keeping the binding
        // in one small helper prevents the same six bindValue() calls from being
        // duplicated in both methods.
        $statement->bindValue(':common_name', $this->common_name, PDO::PARAM_STR);
        $statement->bindValue(':scientific_name', $this->scientific_name, PDO::PARAM_STR);
        $statement->bindValue(':family_name', $this->family_name, PDO::PARAM_STR);
        $statement->bindValue(':primary_habitat', $this->primary_habitat, PDO::PARAM_STR);
        $statement->bindValue(':seasonal_status', $this->seasonal_status, PDO::PARAM_STR);
        $statement->bindValue(':description', $this->description, PDO::PARAM_STR);
    }

    private static function require_database(): void
    {
        if (self::$database === null) {
            throw new RuntimeException('Call Bird::set_database() before using the Bird model.');
        }
    }
}
