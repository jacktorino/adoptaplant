<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Plant API
|--------------------------------------------------------------------------
|
| GET    /api/plants.php
| POST   /api/plants.php
| PUT    /api/plants.php?id=1
| DELETE /api/plants.php?id=1
|
| POST/PUT use multipart/form-data so image uploads and camera captures
| can be submitted directly.
|
*/

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config.php';


/*
|--------------------------------------------------------------------------
| Database Check
|--------------------------------------------------------------------------
*/

if (!isset($pdo) || !($pdo instanceof PDO)) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'error' => 'Database connection is not available.'
    ]);

    exit;
}


/*
|--------------------------------------------------------------------------
| JSON Response
|--------------------------------------------------------------------------
*/

function jsonResponse(
    array $data,
    int $status = 200
): never {

    http_response_code($status);

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE |
        JSON_UNESCAPED_SLASHES
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Get String
|--------------------------------------------------------------------------
*/

function postString(string $key): string
{
    return trim(
        (string)($_POST[$key] ?? '')
    );
}


/*
|--------------------------------------------------------------------------
| Upload Directory
|--------------------------------------------------------------------------
*/

$uploadDirectory =
    dirname(__DIR__) .
    DIRECTORY_SEPARATOR .
    'uploads' .
    DIRECTORY_SEPARATOR .
    'plants';


$uploadWebPath =
    'uploads/plants';


/*
|--------------------------------------------------------------------------
| Make Upload Directory
|--------------------------------------------------------------------------
*/

if (!is_dir($uploadDirectory)) {

    if (!mkdir($uploadDirectory, 0755, true)) {

        jsonResponse([
            'success' => false,
            'error' => 'Unable to create plant image upload directory.'
        ], 500);

    }

}


/*
|--------------------------------------------------------------------------
| Upload Image
|--------------------------------------------------------------------------
*/

function uploadPlantImage(
    string $uploadDirectory,
    string $uploadWebPath
): ?string {

    if (
        !isset($_FILES['image']) ||
        !is_array($_FILES['image'])
    ) {
        return null;
    }


    $file = $_FILES['image'];


    if (
        !isset($file['error']) ||
        $file['error'] === UPLOAD_ERR_NO_FILE
    ) {
        return null;
    }


    if ($file['error'] !== UPLOAD_ERR_OK) {

        $messages = [

            UPLOAD_ERR_INI_SIZE =>
                'The uploaded image is too large.',

            UPLOAD_ERR_FORM_SIZE =>
                'The uploaded image is too large.',

            UPLOAD_ERR_PARTIAL =>
                'The image upload was incomplete.',

            UPLOAD_ERR_NO_TMP_DIR =>
                'The server is missing a temporary upload directory.',

            UPLOAD_ERR_CANT_WRITE =>
                'The server could not save the image.',

            UPLOAD_ERR_EXTENSION =>
                'The image upload was blocked by the server.'

        ];


        jsonResponse([
            'success' => false,
            'error' =>
                $messages[$file['error']]
                ?? 'Image upload failed.'
        ], 422);

    }


    /*
     * Maximum 8 MB
     */

    if ((int)$file['size'] > 8 * 1024 * 1024) {

        jsonResponse([
            'success' => false,
            'error' => 'Image must not exceed 8 MB.'
        ], 422);

    }


    /*
     * Validate MIME type
     */

    $finfo =
        new finfo(FILEINFO_MIME_TYPE);


    $mime =
        $finfo->file($file['tmp_name']);


    $allowed = [

        'image/jpeg' => 'jpg',

        'image/png' => 'png',

        'image/webp' => 'webp',

        'image/gif' => 'gif'

    ];


    if (!isset($allowed[$mime])) {

        jsonResponse([
            'success' => false,
            'error' =>
                'Invalid image format. Please use JPG, PNG, WEBP, or GIF.'
        ], 422);

    }


    /*
     * Generate safe filename
     */

    $filename =
        'plant_' .
        date('Ymd_His') .
        '_' .
        bin2hex(random_bytes(6)) .
        '.' .
        $allowed[$mime];


    $destination =
        $uploadDirectory .
        DIRECTORY_SEPARATOR .
        $filename;


    if (!move_uploaded_file(
        $file['tmp_name'],
        $destination
    )) {

        jsonResponse([
            'success' => false,
            'error' => 'Unable to save uploaded image.'
        ], 500);

    }


    return $uploadWebPath . '/' . $filename;
}


/*
|--------------------------------------------------------------------------
| Delete Old Uploaded Image
|--------------------------------------------------------------------------
*/

function deletePlantImage(
    ?string $image
): void {

    if (!$image) {
        return;
    }


    /*
     * Only delete files inside uploads/plants.
     */

    if (
        !str_starts_with(
            $image,
            'uploads/plants/'
        )
    ) {
        return;
    }


    $filename =
        basename($image);


    $file =
        dirname(__DIR__) .
        DIRECTORY_SEPARATOR .
        'uploads' .
        DIRECTORY_SEPARATOR .
        'plants' .
        DIRECTORY_SEPARATOR .
        $filename;


    if (is_file($file)) {

        @unlink($file);

    }

}


/*
|--------------------------------------------------------------------------
| Method
|--------------------------------------------------------------------------
*/

$method =
    strtoupper(
        $_SERVER['REQUEST_METHOD'] ?? 'GET'
    );


/*
|--------------------------------------------------------------------------
| GET
|--------------------------------------------------------------------------
*/

if ($method === 'GET') {

    try {

        $sql = "
            SELECT
                id,
                campus,
                scientific_name,
                common_name,
                description,
                uses,
                assigned_unit,
                assigned_personnel,
                remarks,
                status,
                image
            FROM plants
            ORDER BY id DESC
        ";


        $stmt =
            $pdo->query($sql);


        $rows =
            $stmt->fetchAll(
                PDO::FETCH_ASSOC
            );


        $plants = [];


        foreach ($rows as $row) {

            $plants[] = [

                'id' =>
                    (int)$row['id'],

                'campus' =>
                    $row['campus'] ?? '',

                'scientificName' =>
                    $row['scientific_name'] ?? '',

                'commonName' =>
                    $row['common_name'] ?? '',

                'description' =>
                    $row['description'] ?? '',

                'uses' =>
                    $row['uses'] ?? '',

                'assignedUnit' =>
                    $row['assigned_unit'] ?? '',

                'assignedPersonnel' =>
                    $row['assigned_personnel'] ?? '',

                'remarks' =>
                    $row['remarks'] ?? '',

                'status' =>
                    $row['status'] ?? 'available',

                'image' =>
                    $row['image'] ?? ''

            ];

        }


        jsonResponse([
            'success' => true,
            'plants' => $plants
        ]);

    } catch (PDOException $e) {

        jsonResponse([
            'success' => false,
            'error' => 'Failed to load plants.'
        ], 500);

    }

}


/*
|--------------------------------------------------------------------------
| POST - CREATE
|--------------------------------------------------------------------------
*/

if ($method === 'POST') {

    /*
     * IMPORTANT:
     * Accept both camelCase and snake_case names.
     *
     * This makes the API tolerant of old frontend code.
     */

    $commonName =
        trim(
            (string)(
                $_POST['commonName']
                ??
                $_POST['common_name']
                ??
                ''
            )
        );


    $scientificName =
        trim(
            (string)(
                $_POST['scientificName']
                ??
                $_POST['scientific_name']
                ??
                ''
            )
        );


    $description =
        trim(
            (string)(
                $_POST['description']
                ?? ''
            )
        );


    $uses =
        trim(
            (string)(
                $_POST['uses']
                ?? ''
            )
        );


    $campus =
        trim(
            (string)(
                $_POST['campus']
                ?? ''
            )
        );


    $assignedUnit =
        trim(
            (string)(
                $_POST['assignedUnit']
                ??
                $_POST['assigned_unit']
                ??
                ''
            )
        );


    $assignedPersonnel =
        trim(
            (string)(
                $_POST['assignedPersonnel']
                ??
                $_POST['assigned_personnel']
                ??
                ''
            )
        );


    $remarks =
        trim(
            (string)(
                $_POST['remarks']
                ?? ''
            )
        );


    $status =
        trim(
            (string)(
                $_POST['status']
                ?? 'available'
            )
        );


    if ($commonName === '') {

        jsonResponse([
            'success' => false,
            'error' => 'Common name is required.'
        ], 422);

    }


    /*
     * Validate status
     */

    $allowedStatuses = [
        'available',
        'adopted'
    ];


    if (!in_array(
        $status,
        $allowedStatuses,
        true
    )) {

        $status = 'available';

    }


    /*
     * Upload image
     */

    $image =
        uploadPlantImage(
            $uploadDirectory,
            $uploadWebPath
        );


    try {

        $sql = "
            INSERT INTO plants (
                campus,
                scientific_name,
                common_name,
                description,
                uses,
                assigned_unit,
                assigned_personnel,
                remarks,
                status,
                image
            )
            VALUES (
                :campus,
                :scientific_name,
                :common_name,
                :description,
                :uses,
                :assigned_unit,
                :assigned_personnel,
                :remarks,
                :status,
                :image
            )
        ";


        $stmt =
            $pdo->prepare($sql);


        $stmt->execute([

            ':campus' =>
                $campus,

            ':scientific_name' =>
                $scientificName,

            ':common_name' =>
                $commonName,

            ':description' =>
                $description,

            ':uses' =>
                $uses,

            ':assigned_unit' =>
                $assignedUnit,

            ':assigned_personnel' =>
                $assignedPersonnel,

            ':remarks' =>
                $remarks,

            ':status' =>
                $status,

            ':image' =>
                $image

        ]);


        $id =
            (int)$pdo->lastInsertId();


        jsonResponse([
            'success' => true,
            'message' => 'Plant created successfully.',
            'id' => $id
        ], 201);


    } catch (PDOException $e) {

        if ($image) {
            deletePlantImage($image);
        }


        jsonResponse([
            'success' => false,
            'error' => 'Failed to create plant.'
        ], 500);

    }

}


/*
|--------------------------------------------------------------------------
| PUT - UPDATE
|--------------------------------------------------------------------------
|
| PHP does not populate $_POST / $_FILES for multipart PUT requests
| reliably.
|
| Therefore the frontend sends an update as POST with:
|
| _method=PUT
|
*/

if (
    $method === 'PUT' ||
    (
        $method === 'POST' &&
        isset($_POST['_method']) &&
        strtoupper(
            (string)$_POST['_method']
        ) === 'PUT'
    )
) {

    $id =
        filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );


    if (!$id) {

        jsonResponse([
            'success' => false,
            'error' => 'Invalid plant ID.'
        ], 400);

    }


    /*
     * Existing record
     */

    $stmt =
        $pdo->prepare("
            SELECT *
            FROM plants
            WHERE id = :id
            LIMIT 1
        ");


    $stmt->execute([
        ':id' => $id
    ]);


    $existing =
        $stmt->fetch(
            PDO::FETCH_ASSOC
        );


    if (!$existing) {

        jsonResponse([
            'success' => false,
            'error' => 'Plant not found.'
        ], 404);

    }


    $commonName =
        trim(
            (string)(
                $_POST['commonName']
                ??
                $_POST['common_name']
                ??
                ''
            )
        );


    $scientificName =
        trim(
            (string)(
                $_POST['scientificName']
                ??
                $_POST['scientific_name']
                ??
                ''
            )
        );


    $description =
        trim(
            (string)(
                $_POST['description']
                ?? ''
            )
        );


    $uses =
        trim(
            (string)(
                $_POST['uses']
                ?? ''
            )
        );


    $campus =
        trim(
            (string)(
                $_POST['campus']
                ?? ''
            )
        );


    $assignedUnit =
        trim(
            (string)(
                $_POST['assignedUnit']
                ??
                $_POST['assigned_unit']
                ??
                ''
            )
        );


    $assignedPersonnel =
        trim(
            (string)(
                $_POST['assignedPersonnel']
                ??
                $_POST['assigned_personnel']
                ??
                ''
            )
        );


    $remarks =
        trim(
            (string)(
                $_POST['remarks']
                ?? ''
            )
        );


    $status =
        trim(
            (string)(
                $_POST['status']
                ??
                $existing['status']
                ??
                'available'
            )
        );


    if ($commonName === '') {

        jsonResponse([
            'success' => false,
            'error' => 'Common name is required.'
        ], 422);

    }


    if (!in_array(
        $status,
        [
            'available',
            'adopted'
        ],
        true
    )) {

        $status =
            $existing['status']
            ?: 'available';

    }


    /*
     * Determine whether a new image was uploaded.
     */

    $newImage =
        uploadPlantImage(
            $uploadDirectory,
            $uploadWebPath
        );


    $finalImage =
        $newImage
        ?: (
            $existing['image']
            ?? null
        );


    try {

        $sql = "
            UPDATE plants
            SET
                campus = :campus,
                scientific_name = :scientific_name,
                common_name = :common_name,
                description = :description,
                uses = :uses,
                assigned_unit = :assigned_unit,
                assigned_personnel = :assigned_personnel,
                remarks = :remarks,
                status = :status,
                image = :image
            WHERE id = :id
        ";


        $stmt =
            $pdo->prepare($sql);


        $stmt->execute([

            ':campus' =>
                $campus,

            ':scientific_name' =>
                $scientificName,

            ':common_name' =>
                $commonName,

            ':description' =>
                $description,

            ':uses' =>
                $uses,

            ':assigned_unit' =>
                $assignedUnit,

            ':assigned_personnel' =>
                $assignedPersonnel,

            ':remarks' =>
                $remarks,

            ':status' =>
                $status,

            ':image' =>
                $finalImage,

            ':id' =>
                $id

        ]);


        /*
         * Delete old image only after successful DB update.
         */

        if (
            $newImage &&
            !empty($existing['image']) &&
            $existing['image'] !== $newImage
        ) {

            deletePlantImage(
                $existing['image']
            );

        }


        jsonResponse([
            'success' => true,
            'message' => 'Plant updated successfully.'
        ]);


    } catch (PDOException $e) {

        /*
         * If DB update fails, remove newly uploaded image.
         */

        if ($newImage) {

            deletePlantImage(
                $newImage
            );

        }


        jsonResponse([
            'success' => false,
            'error' => 'Failed to update plant.'
        ], 500);

    }

}


/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/

if ($method === 'DELETE') {

    $id =
        filter_input(
            INPUT_GET,
            'id',
            FILTER_VALIDATE_INT
        );


    if (!$id) {

        jsonResponse([
            'success' => false,
            'error' => 'Invalid plant ID.'
        ], 400);

    }


    try {

        $stmt =
            $pdo->prepare("
                SELECT image
                FROM plants
                WHERE id = :id
                LIMIT 1
            ");


        $stmt->execute([
            ':id' => $id
        ]);


        $plant =
            $stmt->fetch(
                PDO::FETCH_ASSOC
            );


        if (!$plant) {

            jsonResponse([
                'success' => false,
                'error' => 'Plant not found.'
            ], 404);

        }


        $stmt =
            $pdo->prepare("
                DELETE FROM plants
                WHERE id = :id
            ");


        $stmt->execute([
            ':id' => $id
        ]);


        if (!empty($plant['image'])) {

            deletePlantImage(
                $plant['image']
            );

        }


        jsonResponse([
            'success' => true,
            'message' => 'Plant deleted successfully.'
        ]);


    } catch (PDOException $e) {

        jsonResponse([
            'success' => false,
            'error' => 'Failed to delete plant.'
        ], 500);

    }

}


/*
|--------------------------------------------------------------------------
| Unsupported
|--------------------------------------------------------------------------
*/

jsonResponse([
    'success' => false,
    'error' => 'Method not allowed.'
], 405);