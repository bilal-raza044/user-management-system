<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\HTTP\Exceptions\HTTPException;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class UserController extends ResourceController
{
    private const MYSQL_DUPLICATE_ENTRY = 1062;

    protected $format = 'json';
    protected $modelName = UserModel::class;

    public function index()
    {
        $query   = $this->request->getGet('q');
        $sort    = $this->request->getGet('sort');
        $perPage = min(100, max(1, (int) ($this->request->getGet('per_page') ?? 10)));

        $this->model->search(is_string($query) ? $query : '')->sort(is_string($sort) ? $sort : '');
        $total    = $this->model->countAllResults(false);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page     = min($lastPage, max(1, (int) $this->request->getGet('page')));

        return $this->respond([
            'data' => $this->model->findAll($perPage, ($page - 1) * $perPage),
            'meta' => [
                'page'      => $page,
                'per_page'  => $perPage,
                'total'     => $total,
                'last_page' => $lastPage,
            ],
        ]);
    }

    public function show($id = null)
    {
        $user = $this->model->find($id);

        return $user ? $this->respond(['data' => $user]) : $this->failNotFound('User not found');
    }

    public function create()
    {
        $data = $this->payload();

        if ($data === null) {
            return $this->failInvalidBody();
        }

        return $this->write(fn () => $this->model->insert($data))
            ?? $this->respondCreated(['data' => $this->model->find($this->model->getInsertID())]);
    }

    public function update($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound('User not found');
        }

        $data = $this->payload();

        if ($data === null) {
            return $this->failInvalidBody();
        }

        // The id is only used by the unique email rule, the model never writes it.
        return $this->write(fn () => $this->model->update($id, $data + ['id' => $id]))
            ?? $this->respond(['data' => $this->model->find($id)]);
    }

    public function delete($id = null)
    {
        if (! $this->model->find($id)) {
            return $this->failNotFound('User not found');
        }

        $this->model->delete($id);

        return $this->respondNoContent();
    }

    /**
     * Known fields of the JSON body, or null if there is nothing usable.
     * POST and PUT describe a full user, so missing fields become null. PATCH is partial.
     */
    private function payload(): ?array
    {
        try {
            $body = $this->request->getJSON(true);
        } catch (HTTPException) {
            return null;
        }

        if (! is_array($body)) {
            return null;
        }

        $fields = array_fill_keys($this->model->allowedFields, null);
        $data   = array_intersect_key($body, $fields);

        if (! $this->request->is('patch')) {
            $data += $fields;
        }

        return $data === [] ? null : $data;
    }

    /**
     * Runs an insert or update and returns the 422 response if it was rejected.
     */
    private function write(callable $save): ?ResponseInterface
    {
        try {
            if ($save() !== false) {
                return null;
            }
            $errors = $this->model->errors();
        } catch (DatabaseException $e) {
            // Two simultaneous requests can both pass is_unique, the unique index decides.
            if ($e->getCode() !== self::MYSQL_DUPLICATE_ENTRY) {
                throw $e;
            }
            $errors = ['email' => 'This email is already in use.'];
        }

        return $this->fail($errors, 422);
    }

    private function failInvalidBody(): ResponseInterface
    {
        return $this->fail('The request body must be a JSON object with user fields.', 400);
    }
}
