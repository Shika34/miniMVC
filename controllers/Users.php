<?php

class Users extends Controller {
    public $User; 
    
    public function __construct(){
        // On instancie le modèle "User"
        $this->loadModel('User');
    }

    public function index(){
        $users = $this->User->getAll();
        $this->render('index', compact('users'));
    }
    
    public function create() {
        $this->render('create');
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /users');
            exit;
        }

        $name = trim(string: $_POST['name']) ?? '';
        $password = trim (string: $_POST['password']) ??'';
        $email = trim (string: $_POST['email']) ??'';
        $phone = trim (string: $_POST['phone']) ??'';

        if ($name === '' || $password === ''|| $email === ''|| $phone === '') {
            $error = "Le nom, mdp , email, téléphone sont obligatoires";
            $this->render('create', compact( 'error', "name","password","email","phone"));
            return;
        }

        $data = [
            'name' => $name,
            'password'=> $password,
            'email' => $email,
            'phone'=> $phone
        ];

        $this->User->create($data);
        header('Location: /users');
        exit;
    }

    public function delete(int $id = null) {
        if ($id === null) {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        }
        if (!empty($id)) {
            $this->User->delete($id);
        }
        header('Location: /users');
        exit;
    }

    public function edit(int $id = null) {
         if ($id === null) {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        }
        if (empty($id)) {
            http_response_code(404);
            $this->render('404');
            return;
        }

        $user = $this->User->find($id);
        if (!$user){
            http_response_code(404);
            $this->render('404');
            return;
        }

        $this->render('edit', compact('user'));
    }

     // Action de faire la modification
    public function update(int $id = null){
        if ($id === null) {
            $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        }
        if (empty($id) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /users');
            exit;
        }
 
        $name = trim($_POST['name']) ?? '';
        $password = trim($_POST['password']) ?? '';
        $email = trim($_POST['email']) ?? '';
        $phone = trim($_POST['phone']) ?? '';

        if ($name === '' || $password === ''|| $email === ''|| $phone === ''){
            $error = "Le nom, mdp , email, téléphone sont obligatoires";
            $this->render('create', compact( 'error', "name","password","email","phone"));
            return;
        }

        $user = $this->User->find($id);
        $data = [
            'name' => $name,
            'password'=> $password,
            'email' => $email,
            'phone'=> $phone
        ];
        
        $this->User->update($id, $data);
        header('Location: /users');
        exit;
    }

    public function details(int $id = null) {
        if ($id === null) {
            $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        }

        if (empty($id)) {
            http_response_code(404);
            $this->render('404');
            return;
        }
        
        $user = $this->User->find($id);

        if (!$user){
            http_response_code(404);
            $this->render('404');
            return;
        }
        $this->render('details', compact('user'));
    }
}