<?php

namespace App\Controllers;

use App\Models\ImageModel;
use CodeIgniter\Controller;

class Gallery extends Controller
{
    public function index()
    {
        $session = session();

        if (!$session->has('id')) {
            return redirect()->to('/login');
        }

        $imageModel = new ImageModel();

        $data['images'] = $imageModel
            ->where('user_id', $session->get('id'))
            ->findAll();

        return view('gallery/index', $data);
    }

    public function upload()
{
    $session = session();

    if (!$session->has('id')) {
        return redirect()->to('/login');
    }

    $file = $this->request->getFile('image');

    if ($file && $file->isValid() && !$file->hasMoved()) {

        $newName = $file->getRandomName();

        // Carpeta por usuario: /public/uploads/ID/
        $userFolder = FCPATH . 'uploads/' . $session->get('id') . '/';

        // Crear carpeta si no existe
        if (!is_dir($userFolder)) {
            mkdir($userFolder, 0777, true);
        }

        // Mover archivo a la carpeta
        $file->move($userFolder, $newName);

        // Guardar datos en BD
        $imageModel = new ImageModel();
        $imageModel->insert([
            'user_id'  => $session->get('id'),
            'filename' => $newName
        ]);
    }

    return redirect()->to('/gallery');
}


public function delete($id)
{
    $session = session();
    $imageModel = new ImageModel();

    $image = $imageModel->find($id);

    // Validar que la imagen exista y pertenezca al usuario
    if ($image && $image['user_id'] == $session->get('id')) {

        // Ruta completa del archivo
        $filePath = FCPATH . 'uploads/' . $session->get('id') . '/' . $image['filename'];

        // Eliminar archivo físico
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Eliminar registro de la BD
        $imageModel->delete($id);
    }

    return redirect()->to('/gallery');
}
}
