<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ImageModel;
use CodeIgniter\Controller;

class Admin extends Controller
{
    public function users()
    {
        $session = session();

        if (!$session->has('id') || $session->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $data['users'] = $userModel->findAll();

        return view('admin/users', $data);
    }

    public function deleteUser($id)
    {
        $session = session();

        if (!$session->has('id') || $session->get('role') != 'admin') {
            return redirect()->to('/login');
        }

        if ($id == $session->get('id')) {
            // No se puede borrar a sí mismo
            return redirect()->to('/admin/users');
        }

        $userModel = new UserModel();
        $imageModel = new ImageModel();

        // Eliminar imágenes del usuario
        $images = $imageModel->where('user_id', $id)->findAll();
        foreach ($images as $img) {
            $filePath = FCPATH.'uploads/'.$id.'/'.$img['filename'];
            if(file_exists($filePath)) unlink($filePath);
        }

        $imageModel->where('user_id', $id)->delete();
        $userModel->delete($id);

        return redirect()->to('/admin/users');
    }

 public function images()
{  
    $session = session();
    if (!$session->has('id') || $session->get('role') != 'admin') {
        return redirect()->to('/login');
    }

    $imageModel = new \App\Models\ImageModel();
    $userModel = new \App\Models\UserModel();

    $images = $imageModel->findAll();

    // Adjuntar el nombre de usuario a cada imagen
    foreach ($images as &$img) {
        $user = $userModel->find($img['user_id']);
        $img['username'] = $user ? $user['username'] : 'Desconocido';
    }

    return view('admin/images', ['images' => $images]);
}

public function deleteImage($id)
{
    $session = session();
    if (!$session->has('id') || $session->get('role') != 'admin') {
        return redirect()->to('/login');
    }

    $imageModel = new \App\Models\ImageModel();
    $image = $imageModel->find($id);

    if ($image) {
        $filePath = FCPATH . 'uploads/' . $image['user_id'] . '/' . $image['filename'];
        if (file_exists($filePath)) unlink($filePath);

        $imageModel->delete($id);
    }

    return redirect()->to('/admin/images');
}
}
