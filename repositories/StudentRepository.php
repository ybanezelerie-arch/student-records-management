<?php
declare(strict_types=1);

class StudentRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Retrieve all students with optional search and program filters.
    public function getAll(
        ?string $search = null,
        ?string $program = null,
        int $limit = 25,
        int $offset = 0
    ): array {
        $conditions = [];
        $params = [];

        if ($program !== null && $program !== '') {
            $conditions[] = 'program = :program';
            $params['program'] = $program;
        }

        if ($search !== null && trim($search) !== '') {
            $conditions[] = '(first_name LIKE :search_first OR last_name LIKE :search_last)';
            $params['search_first'] = '%' . trim($search) . '%';
            $params['search_last'] = '%' . trim($search) . '%';
        }

        $where = $conditions
            ? ' WHERE ' . implode(' AND ', $conditions)
            : '';

        $sql = "SELECT id, first_name, middle_initial, last_name,
                       program, year_level
                FROM students
                {$where}
                ORDER BY id ASC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);

        foreach ($params as $name => $value) {
            $stmt->bindValue(':' . $name, $value, PDO::PARAM_STR);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Retrieve one student by ID.
    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, first_name, middle_initial, last_name,
                    program, year_level
             FROM students
             WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);

        $student = $stmt->fetch();

        return $student ?: null;
    }

    // Create a new student record.
    public function create(array $student): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO students
             (first_name, middle_initial, last_name, program, year_level)
             VALUES
             (:first_name, :middle_initial, :last_name, :program, :year_level)'
        );

        $stmt->execute($student);

        return (int) $this->pdo->lastInsertId();
    }

    // Update an existing student record.
    public function update(int $id, array $student): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE students
             SET first_name = :first_name,
                 middle_initial = :middle_initial,
                 last_name = :last_name,
                 program = :program,
                 year_level = :year_level
             WHERE id = :id'
        );

        $student['id'] = $id;

        $stmt->execute($student);

        return $stmt->rowCount() > 0;
    }

    // Delete a student record.
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            'DELETE FROM students WHERE id = :id'
        );

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
