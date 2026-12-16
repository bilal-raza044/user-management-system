<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\HTTP\ResponseInterface;

class Student extends ResourceController
{
    protected $modelName = 'App\Models\StudentModel';
    protected $format    = 'json';

    /**
     * Return an array of resource objects, themselves in array format.
     *
     * @return ResponseInterface
     */
    public function index()
    {
        $students = $this->model->findAll();

        return $this->respond($students);
    }

    /**
     * Return the properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function show($id = null)
    {
        $student = $this->model->find($id);

        if (!$student) {
            return $this->failNotFound('Student not found');
        }

        return $this->respond($student);
    }

    /**
     * Return a new resource object, with default properties.
     *
     * @return ResponseInterface
     */
    public function new()
    {
        // ResourceController new() not needed for API-only responses.
        return $this->fail('Not implemented', 501);
    }

    /**
     * Create a new resource object, from "posted" parameters.
     *
     * @return ResponseInterface
     */
    public function create()
    {
        // Accept JSON, form-data, or raw input. Some environments may not provide
        // `getJSON()`, so decode the raw body safely instead.
        $body = $this->request->getBody();
        $json = null;
        if (!empty($body)) {
            $decoded = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $json = $decoded;
            }
        }

        if (!empty($json)) {
            $data = $json;
        } else {
            $post = $this->request->getPost();
            $raw  = $this->request->getRawInput();
            $data = $post ?: $raw ?: [];
        }

        if (empty($data)) {
            return $this->failValidationErrors('No input data provided');
        }

        if (!$this->model->insert($data)) {
            return $this->fail($this->model->errors());
        }

        $id = $this->model->getInsertID();

        $student = $this->model->find($id);

        return $this->respondCreated($student);
    }

    /**
     * Return the editable properties of a resource object.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function edit($id = null)
    {
        // ResourceController edit() not needed for API-only responses.
        return $this->fail('Not implemented', 501);
    }

    /**
     * Add or update a model resource, from "posted" properties.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function update($id = null)
    {
        // Accept JSON, form-data, or raw input. Decode raw body first (safer
        // across environments) and fall back to form/raw input.
        $body = $this->request->getBody();
        $json = null;
        if (!empty($body)) {
            $decoded = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $json = $decoded;
            }
        }

        if (!empty($json)) {
            $data = $json;
        } else {
            $post = $this->request->getPost();
            $raw  = $this->request->getRawInput();
            $data = $post ?: $raw ?: [];
        }

        

        if (!$this->model->find($id)) {
            return $this->failNotFound('Student not found');
        }
        
        unset($data['id']);

        if (!$this->model->update($id, $data)) {
            
            return $this->fail($this->model->errors());
        }

        return $this->respond($this->model->find($id));

        $student = $this->model->find($id);

        return $this->respond($student);
    }

    /**
     * Delete the designated resource object from the model.
     *
     * @param int|string|null $id
     *
     * @return ResponseInterface
     */
    public function delete($id = null)
    {
        if (!$this->model->find($id)) {
            return $this->failNotFound('Student not found');
        }

        $this->model->delete($id);

        return $this->respondDeleted(['id' => $id]);
    }
}
