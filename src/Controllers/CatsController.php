<?php
namespace Josh\SiaLab7\Controllers;

use Josh\SiaLab7\Models\CatModel;

class CatsController
{
    private $model;

    /**
     * Inject CatModel dependency
     */
    public function __construct(CatModel $model)
    {
        $this->model = $model;
    }

    /**
     * GET /cats
     */
    public function index()
    {
        $cats = $this->model->getAll();
        $this->jsonResponse($cats);
    }

    /**
     * GET /cats/{id}
     */
    public function show($id)
    {
        $cat = $this->model->getById($id);

        if (!$cat) {
            $this->jsonResponse(["error" => "Cat not found"], 404);
            return;
        }

        $this->jsonResponse($cat);
    }

    /**
     * POST /cats
     */
    public function store()
    {
        $raw = file_get_contents("php://input");
        $data = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->jsonResponse(["error" => "Invalid JSON body"], 400);
            return;
        }

        // require name, owner, birth; allow gender to default to 'M' if missing
        if (!isset($data['name'], $data['owner'], $data['birth'])) {
            $this->jsonResponse(["error" => "Missing required fields"], 400);
            return;
        }

        $gender = isset($data['gender']) ? $data['gender'] : 'M';

        $ok = $this->model->create(
            $data['name'],
            $data['owner'],
            $data['birth'],
            $gender
        );

        if ($ok) {
            $this->jsonResponse(["message" => "Cat created"], 201);
        } else {
            $this->jsonResponse(["error" => "Create failed"], 500);
        }
    }

    /**
     * PUT /cats/{id}
     */
    public function update($id)
    {
        $raw = file_get_contents("php://input");
        $data = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->jsonResponse(["error" => "Invalid JSON body"], 400);
            return;
        }

        // require name, owner, birth; allow gender to default to existing or 'M'
        if (!isset($data['name'], $data['owner'], $data['birth'])) {
            $this->jsonResponse(["error" => "Missing required fields"], 400);
            return;
        }

        $gender = isset($data['gender']) ? $data['gender'] : 'M';

        $updated = $this->model->update(
            $id,
            $data['name'],
            $data['owner'],
            $data['birth'],
            $gender
        );

        if (!$updated) {
            $this->jsonResponse(["error" => "Update failed"], 500);
            return;
        }

        $this->jsonResponse(["message" => "Cat updated"]);
    }

    /**
     * DELETE /cats/{id}
     */
    public function destroy($id)
    {
        $deleted = $this->model->delete($id);

        if (!$deleted) {
            $this->jsonResponse(["error" => "Delete failed"], 400);
            return;
        }

        $this->jsonResponse(["message" => "Cat deleted"]);
    }

    /**
     * Helper function for JSON responses
     */
    private function jsonResponse($data, $status = 200)
    {
        http_response_code($status);
        header("Content-Type: application/json");
        echo json_encode($data);
    }
}