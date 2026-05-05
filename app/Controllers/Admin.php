<?php

namespace App\Controllers;

class Admin extends BaseController
{
    public function login(){
        //write the login controller here 

        if($this->request->getMethod() === 'POST') {
            $post = $this->request->getPost(['email', 'password']);
            $admin_model = new \App\Models\AdminModel();
            $admin = $admin_model->where('email', $post['email'])
            ->where('password', sha1($post['password']))
            ->first();
            //dd($admin);
            $session = session();
            if(!$admin){
                // dd('invalid);
                $session->setFlashdata('invalid', 'Invalid username or password');
            } else {
                $this->setAdminSession($admin);
                return redirect()->to(base_url('item'));
            }
        }
        return view('admin/login');
    }
    public function logout(){
        session()->destroy();
        return redirect()->to('admin/login');
    }
    // Add this method to fix the red line error
    private function setAdminSession($admin)
    {
        $session = session();
        $data = [
            'admin_id' => $admin->id,
            'admin_email' => $admin->email,
            'isLoggedIn' => true
        ];
        $session->set($data);
    }


}