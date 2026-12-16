<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ProductModel;

/**
 * @property \CodeIgniter\HTTP\IncomingRequest $request
 */
class ProductController extends ResourceController
{
    protected $format = 'json';

    /**
     * Use ProductModel for data operations.
     * ResourceController will populate $this->model when modelName is set.
     */
    protected $modelName = ProductModel::class;

    public function index()
    {
        $products = $this->model->orderBy('created_at', 'DESC')->findAll(100);

        return $this->respond($products);
    }

    public function show($id = null)
    {
        if (!$id) {
            return $this->fail('Product id is required', 400);
        }

        $product = $this->model->find($id);

        if (!$product) {
            return $this->failNotFound('Product not found');
        }

        return $this->respond($product);
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if (!$this->validate($this->model->getValidationRules())) {
            return $this->fail($this->validator->getErrors());
        }

        $id = $this->model->insert($data);

        if ($id === false) {
            return $this->failServerError('Unable to create product');
        }

        $product = $this->model->find($id);

        return $this->respondCreated($product);
    }

    public function edit($id = null)
    {
        return $this->show($id);
    }

    public function update($id = null)
    {
        if (!$id) {
            return $this->fail('Product id is required', 400);
        }

        $product = $this->model->find($id);
        if (!$product) {
            return $this->failNotFound('Product not found');
        }

        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();

        // For update, merge existing with incoming to allow partial updates
        $updated = array_merge($product, (array) $data);

        if (!$this->validate($this->model->getValidationRules())) {
            return $this->fail($this->validator->getErrors());
        }

        $ok = $this->model->update($id, $updated);

        if ($ok === false) {
            return $this->failServerError('Unable to update product');
        }

        $product = $this->model->find($id);

        return $this->respond($product);
    }

    public function delete($id = null)
    {
        if (!$id) {
            return $this->fail('Product id is required', 400);
        }

        $product = $this->model->find($id);
        if (!$product) {
            return $this->failNotFound('Product not found');
        }

        $ok = $this->model->delete($id);

        if ($ok === false) {
            return $this->failServerError('Unable to delete product');
        }

        return $this->respondDeleted(['id' => $id, 'message' => 'Product deleted']);
    }
}
