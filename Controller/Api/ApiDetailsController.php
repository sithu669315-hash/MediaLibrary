<?php

require_once BASE_PATH . '/Model/Service/CatalogService.php';

/**
 * API Controller
 * Returns single catalog item as JSON
 */
class ApiDetailsController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    /**
     * GET: api-details&id=1
     */
    public function show(): void
    {
        header('Content-Type: application/json');

        try {
            // Validate ID
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

            if (!$id) {
                http_response_code(400);

                echo json_encode([
                    'success' => false,
                    'message' => 'Invalid or missing ID'
                ]);
                return;
            }

            // Get data from service
            $item = $this->catalogService->getSingleItem($id);

            if (empty($item)) {
                http_response_code(404);

                echo json_encode([
                    'success' => false,
                    'message' => 'Item not found'
                ]);
                return;
            }

            // Success response
            http_response_code(200);

            echo json_encode([
                'success' => true,
                'message' => 'Item fetched successfully',
                'data' => $item
            ]);

        } catch (Exception $e) {

            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}