<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Load database connection and repository.
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../repositories/StudentRepository.php';

$studentRepository = new StudentRepository($pdo);

// Standard JSON response.
function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );
    exit;
}

// Read JSON request body.
function readJsonBody(): array
{
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?: '', true);

    if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
        respond(400, [
            'error' => 'Request body must be a valid JSON object'
        ]);
    }

    return $data;
}

// Calculate text length.
function textLength(string $value): int
{
    return function_exists('mb_strlen')
        ? mb_strlen($value)
        : strlen($value);
}

// Validate student information.
function validateStudent(array $data): array
{
    $first = trim((string)($data['first_name'] ?? ''));
    $middle = trim((string)($data['middle_initial'] ?? ''));
    $last = trim((string)($data['last_name'] ?? ''));
    $program = $data['program'] ?? '';
    $year = filter_var(
        $data['year_level'] ?? null,
        FILTER_VALIDATE_INT
    );

    $errors = [];

    if ($first === '' || textLength($first) > 80) {
        $errors['first_name'] =
            'Required; maximum 80 characters.';
    }

    if ($middle !== '' && textLength($middle) > 1) {
        $errors['middle_initial'] =
            'Use one character or an empty string.';
    }

    if ($last === '' || textLength($last) > 80) {
        $errors['last_name'] =
            'Required; maximum 80 characters.';
    }

    if (!in_array($program, ['BSIT', 'BSIS', 'BSCS'], true)) {
        $errors['program'] =
            'Must be BSIT, BSIS, or BSCS.';
    }

    if ($year === false || $year < 1 || $year > 4) {
        $errors['year_level'] =
            'Must be an integer from 1 to 4.';
    }

    if ($errors) {
        respond(422, [
            'error' => 'Validation failed',
            'details' => $errors
        ]);
    }

    return [
        'first_name' => $first,
        'middle_initial' => $middle === '' ? null : $middle,
        'last_name' => $last,
        'program' => $program,
        'year_level' => $year
    ];
}

// Validate student ID.
$method = $_SERVER['REQUEST_METHOD'];
$idRaw = $_GET['id'] ?? null;
$id = null;

if ($idRaw !== null) {
    $id = filter_var(
        $idRaw,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($id === false) {
        respond(400, [
            'error' => 'id must be a positive integer'
        ]);
    }
}

try {
    switch ($method) {

        // GET: Retrieve students.
        case 'GET':

            if ($id !== null) {
                $student = $studentRepository->getById($id);

                if (!$student) {
                    respond(404, [
                        'error' => 'Student not found'
                    ]);
                }

                respond(200, ['data' => $student]);
            }

            $program = $_GET['program'] ?? null;
            $search = $_GET['search'] ?? null;

            if ($program !== null && $program !== '') {
                if (!in_array($program, ['BSIT', 'BSIS', 'BSCS'], true)) {
                    respond(422, [
                        'error' => 'program must be BSIT, BSIS, or BSCS'
                    ]);
                }
            }

            if ($search !== null) {
                $search = trim((string)$search);

                if (textLength($search) > 80) {
                    respond(422, [
                        'error' => 'search must be 80 characters or fewer'
                    ]);
                }
            }

            $limit = filter_var(
                $_GET['limit'] ?? 25,
                FILTER_VALIDATE_INT
            );

            $offset = filter_var(
                $_GET['offset'] ?? 0,
                FILTER_VALIDATE_INT
            );

            if ($limit === false || $limit < 1 || $limit > 100) {
                respond(400, [
                    'error' => 'limit must be an integer from 1 to 100'
                ]);
            }

            if ($offset === false || $offset < 0) {
                respond(400, [
                    'error' => 'offset must be a non-negative integer'
                ]);
            }

            $students = $studentRepository->getAll(
                $search,
                $program,
                $limit,
                $offset
            );

            respond(200, ['data' => $students]);


        // POST: Create a student.
        case 'POST':

            $student = validateStudent(readJsonBody());

            $newId = $studentRepository->create($student);

            $student['id'] = $newId;

            respond(201, [
                'message' => 'Student created',
                'data' => $student
            ]);


        // PUT: Update a student.
        case 'PUT':

            if ($id === null) {
                respond(400, [
                    'error' => 'Provide id, e.g. ?id=3'
                ]);
            }

            $student = validateStudent(readJsonBody());

            // Check whether the student exists.
            $existingStudent = $studentRepository->getById($id);

            if (!$existingStudent) {
                respond(404, [
                    'error' => 'Student not found'
                ]);
            }

            $studentRepository->update($id, $student);

            $student['id'] = $id;

            respond(200, [
                'message' => 'Student updated',
                'data' => $student
            ]);


        // DELETE: Remove a student.
        case 'DELETE':

            if ($id === null) {
                respond(400, [
                    'error' => 'Provide id, e.g. ?id=3'
                ]);
            }

            $existingStudent = $studentRepository->getById($id);

            if (!$existingStudent) {
                respond(404, [
                    'error' => 'Student not found'
                ]);
            }

            $studentRepository->delete($id);

            respond(200, [
                'message' => 'Student deleted',
                'id' => $id
            ]);


        default:

            header('Allow: GET, POST, PUT, DELETE, OPTIONS');

            respond(405, [
                'error' => 'Method not allowed'
            ]);
    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    respond(500, [
        'error' => 'A database error occurred'
    ]);
}
