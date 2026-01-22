<?php

class Articles extends Controller {
    public $Article; 
    
    public function __construct(){
        // On instancie le modèle "Article"
        $this->loadModel('Article');
    }

    public function index(){
        // On stocke la liste des articles dans $articles
        $articles = $this->Article->getAll();
        // On envoie les données à la vue index
        $this->render('index', compact('articles'));
    }
    
    public function create() {
        $this->render('create');
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /articles');
            exit;
        }

        $title = trim(string: $_POST['title']) ?? '';
        $content = trim (string: $_POST['content']) ??'';

        if ($title === '' || $content === '') {
            $error = "Le titre et la content sont obligatoires";
            $this->render('create', compact( 'error', "title","content"));
            return;
        }

        $data = [
            'title' => $title,
            'content'=> $content,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->Article->create($data);
        header('Location: /articles');
        exit;
    }

    public function delete(int $id = null) {
        if ($id === null) {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        }
        if (!empty($id)) {
            $this->Article->delete($id);
        }
        header('Location: /articles');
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

        $article = $this->Article->find($id);
        if (!$article){
            http_response_code(404);
            $this->render('404');
            return;
        }

        $this->render('edit', compact('article'));
    }

     // Action de faire la modification


    public function update(int $id = null) {
        if ($id === null) {
            $id = isset($_GET['id']) ? (int) $_GET['id'] : null;
        }
        if (empty($id) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /articles');
            exit;
        }
        $title = trim($_POST['title']) ?? '';
        $content = trim($_POST['content']) ?? '';
        if ($title === '' || $content === '') {
            $error = "Le titre et le contenu sont obligatoires";
            $this->render('create',compact('error','title','content'));
            return;
        }
        $article = $this->Article->find($id);
        $data = [
            'title' => $title,
            'content' => $content
        ];
        $this->Article->update($id,$data);
        header('Location: /articles'); // Le header permet de faire la redirection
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
        
        $article = $this->Article->find($id);

        if (!$article){
            http_response_code(404);
            $this->render('404');
            return;
        }
        $this->render('details', compact('article'));
    }
}