<?php

class User extends Controller {
    
    // Show all users (READ)
    public function index() {
        $data['title'] = 'Daftar User';
        $data['users'] = $this->model('User_model')->getAllUsers();
        $this->view('users/list', $data);
    }

    // Show detail user (READ)
    public function detail($id) {
        $data['user'] = $this->model('User_model')->getUserById($id);
        $this->view('users/detail', $data);
    }

    // Show add user form (CREATE)
    public function add() {
        $this->view('users/add');
    }

    // Process add user (CREATE)
    public function store() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email'])
            ];

            if($this->model('User_model')->createUser($data)) {
                Flasher::setFlash('User berhasil', 'ditambahkan', 'success');
                header('Location: ' . BASEURL . '/user');
                exit;
            } else {
                Flasher::setFlash('User gagal', 'ditambahkan', 'danger');
                header('Location: ' . BASEURL . '/user');
                exit;
            }
        }
    }

    // Show edit user form (UPDATE)
    public function edit($id) {
        $data['user'] = $this->model('User_model')->getUserById($id);
        $this->view('users/edit', $data);
    }

    // Process update user (UPDATE)
    public function update() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id' => $_POST['id'],
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email'])
            ];

            if($this->model('User_model')->updateUser($data)) {
                Flasher::setFlash('User berhasil', 'diupdate', 'success');
                header('Location: ' . BASEURL . '/user');
                exit;
            } else {
                Flasher::setFlash('User gagal', 'diupdate', 'danger');
                header('Location: ' . BASEURL . '/user');
                exit;
            }
        }
    }

    // Delete user (DELETE)
    public function delete($id) {
        if($this->model('User_model')->deleteUser($id)) {
            Flasher::setFlash('User berhasil', 'dihapus', 'success');
            header('Location: ' . BASEURL . '/user');
            exit;
        } else {
            Flasher::setFlash('User gagal', 'dihapus', 'danger');
            header('Location: ' . BASEURL . '/user');
            exit;
        }
    }
}