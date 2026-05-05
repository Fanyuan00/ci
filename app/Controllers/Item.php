<?php

namespace App\Controllers;

class Item extends BaseController
{
    public function index(): string
    {
        $item_model = new \App\Models\ItemModel();
        $data['items'] = $item_model->findAll();
        #dd('Hello World');
        return view('item/index', $data);
    }

    public function test(): string
    {
        return ('some data from function test');
    }

    public function view($id)
    {
        $item_model = new \App\Models\ItemModel();
        $data['item'] = $item_model->find($id);
        //dd($data['item']);

        return view('item/view', $data);
    }

public function add()
{
    
    $data = [];
    helper(['form']);

    $validation = \Config\Services::validation();

    if($this->request->getMethod() === 'POST') {
        // Only get name, price, and description
        $post = $this->request->getPost(['name', 'price', 'description']);

        $rules = [
            'name' => [
                'label' => 'Item name',
                'rules' => 'required',
                'errors' => [
                    'required' => 'The Item name field is required.'
                ]
            ],
            'price' => [
                'label' => 'Price',
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Price is required.',
                    'numeric' => 'Price must be a number.'
                ]
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Description is required.'
                ]
            ]
        ];

        if (! $validation->setRules($rules)->run($post)) {
            // Pass validation errors to the view
            $data['validation'] = $validation;
            return view('item/add', $data);
        }

        $item_model = new \App\Models\ItemModel();
        $item_model->save($post);

        return redirect()->to('item/index');
    }

    return view('item/add', $data);
}

    public function edit($id)
    {
        helper(['form']);

    $validation = \Config\Services::validation();
    $item_model = new \App\Models\ItemModel();

    $data['item'] = $item_model->find($id);


    if($this->request->getMethod() === 'POST') {
        // Only get name, price, and description
        $post = $this->request->getPost(['name', 'price', 'description']);

        $rules = [
            'name' => [
                'label' => 'Item name',
                'rules' => 'required',
                'errors' => [
                    'required' => 'The Item name field is required.'
                ]
            ],
            'price' => [
                'label' => 'Price',
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Price is required.',
                    'numeric' => 'Price must be a number.'
                ]
            ],
            'description' => [
                'label' => 'Description',
                'rules' => 'required',
                'errors' => [
                    'required' => 'Description is required.'
                ]
            ]
        ];

        if (! $validation->setRules($rules)->run($post)) {
            
            $data['validation'] = $validation;
            return view('item/edit', $data);
        }
        $item_model->update($id ,$post);
        
        return redirect()->to('item/index');
    }
        return view('item/edit', $data);
    }

    public function delete($id)
    {
        if($this->request->getMethod() === 'POST'){
            $item_model = new \App\Models\ItemModel();
            $item_model->delete($id);
            //dd($data['item']);
            return redirect()->to('item/index');
        }
        $item_model = new \App\Models\ItemModel();
        $data['item'] = $item_model->find($id);
        return view('item/delete', $data);
    }
}
