<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use CodeIgniter\HTTP\ResponseInterface;

class DashboardController extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
             return redirect()->route('login.page')->with('error', 'Please login first.');
        } 
        return view('dashboard');
    }
    public function sendProducts()
    {
        helper(['form', 'url']);
        $productModel = new ProductModel();

        // // Validate form
        // $validationRules = [
        //     'mainimage' => [
        //         'rules' => 'uploaded[mainimage]|is_image[mainimage]|mime_in[mainimage,image/jpg,image/jpeg,image/png,image/gif,image/webp]',
        //         'errors' => [
        //             'uploaded' => 'Please choose an image.',
        //             'is_image' => 'File must be a valid image.',
        //             'mime_in'  => 'Only jpg, jpeg, png, gif, webp formats are allowed.',
        //         ],
        //     ],
        //     'category' => 'required',
        //     'medicinename' => 'required|min_length[2]',
        // ];

        // if (!$this->validate($validationRules)) {
        //     return redirect()->back()->with('error', $this->validator->listErrors());
        // }

        // Handle image upload
        $file = $this->request->getFile('mainimage');
        $newName = $file->getRandomName(); // unique name
        $file->move(FCPATH . 'uploads/products-img', $newName); // move to /public/uploads/products

        // Insert product
        $productModel->insert([
            'image'        => 'uploads/products-img/' . $newName,
            'category'     => $this->request->getPost('category'),
            'product_name' => $this->request->getPost('medicinename'),
        ]);

        return redirect()->route('view.products');
    }
    public function viewProducts()
    {
        $productModel = new ProductModel();
        $data['products'] = $productModel->findAll();
        return view('view-products', $data);
    }
    public function read($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Product not found");
        }

        return view('read-product', ['product' => $product]);
    }
    public function updateProduct($id)
{
    $productModel = new ProductModel();

    
    $data = [
        'category'     => $this->request->getPost('category'),
        'product_name' => $this->request->getPost('medicinename'),
    ];

    $file = $this->request->getFile('mainimage');
    if ($file && $file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/products-img', $newName);
        $data['image'] = 'uploads/products-img/' . $newName;
    }

    $productModel->update($id, $data);

    return redirect()->route('view.products');
}


    public function deleteProduct($id)
    {
        $productModel = new ProductModel();
        $product = $productModel->find($id);

        if ($product && file_exists($product['image'])) {
            unlink($product['image']); // remove file
        }

        $productModel->delete($id);

        return redirect()->route('view.products');
    }
}
