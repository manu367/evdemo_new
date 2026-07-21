<?php
/**
 * ------------------------------------------------------------
 * File Upload Middleware
 * ------------------------------------------------------------
 *
 * Purpose:
 * Validate uploaded files before the controller executes.
 *
 * Responsibilities:
 *  - Check whether a file exists.
 *  - Validate upload errors.
 *  - Validate file size.
 *  - Validate allowed extensions.
 *  - Validate allowed MIME types.
 *  - Pass request to next middleware/controller.
 *
 * This middleware DOES NOT permanently save files.
 * It only validates incoming uploads.
 *
 * Example Flow
 *
 * Browser
 *     │
 *     ▼
 * Select File
 *     │
 *     ▼
 * Submit Form
 *     │
 *     ▼
 * FileUploadMiddleware
 *     │
 *     ├── Invalid File
 *     │      │
 *     │      ▼
 *     │   Stop Request
 *     │
 *     ▼
 * next()
 *     │
 *     ▼
 * Controller
 *     │
 *     ▼
 * move_uploaded_file()
 *
 */
class FileUploadMiddleware{

    /**
     * Maximum upload size
     *
     * Default : 5 MB
     */
    private int $maxFileSize = 5 * 1024 * 1024;

    /**
     * Allowed file extensions
     */
    private array $allowedExtensions = [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'pdf'
    ];

    /**
     * Allowed MIME Types
     */
    private array $allowedMimeTypes = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'application/pdf'
    ];

    /**
     * --------------------------------------------------------
     * Handle Upload Request
     * --------------------------------------------------------
     *
     * @param string $fieldName
     * Input name from HTML form
     *
     * @param callable $next
     *
     * @return mixed
     */
    public function handle(string $fieldName, callable $next)
    {

        /**
         * Check file exists
         */

        if (!isset($_FILES[$fieldName])) {

            http_response_code(400);

            exit("No file uploaded.");
        }

        $file = $_FILES[$fieldName];

        /**
         * Upload Error
         */

        if ($file['error'] !== UPLOAD_ERR_OK) {

            http_response_code(400);

            exit("Upload failed.");
        }

        /**
         * Validate Size
         */

        if ($file['size'] > $this->maxFileSize) {

            http_response_code(400);

            exit("Maximum upload size exceeded.");
        }

        /**
         * Validate Extension
         */

        $extension = strtolower(
            pathinfo($file['name'], PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $this->allowedExtensions, true)) {

            http_response_code(400);

            exit("File extension not allowed.");
        }

        /**
         * Validate MIME Type
         */

        $mime = mime_content_type($file['tmp_name']);

        if (!in_array($mime, $this->allowedMimeTypes, true)) {

            http_response_code(400);

            exit("Invalid file type.");
        }

        /**
         * Store validated file
         * so controller can use it.
         */

        $_REQUEST['uploadedFile'] = $file;

        /**
         * Continue Request
         */

        return $next();
    }

    /**
     * --------------------------------------------------------
     * Change Maximum Upload Size
     * --------------------------------------------------------
     */

    public function setMaxFileSize(int $bytes): void
    {
        $this->maxFileSize = $bytes;
    }

    /**
     * --------------------------------------------------------
     * Change Allowed Extensions
     * --------------------------------------------------------
     */

    public function setAllowedExtensions(array $extensions): void
    {
        $this->allowedExtensions = $extensions;
    }

    /**
     * --------------------------------------------------------
     * Change Allowed MIME Types
     * --------------------------------------------------------
     */

    public function setAllowedMimeTypes(array $mimeTypes): void
    {
        $this->allowedMimeTypes = $mimeTypes;
    }
}