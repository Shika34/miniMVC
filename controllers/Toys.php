<?php

class Toys extends Controller {
    public function __construct() {
        $this->loadModel("Toys");
    }

    public function index()
    {
        $toys = $this->Toy->getAll();
        $this->render("index", compact("toys"));

    }
    public function getById($id)
    {
        $toy = $this->Toy->find($id);
        $this->render("details", compact("toy"));
    }
    public function create()
    {
        $this->render("create");
    }
    public function save()
    {
        $data = [
            "title" => $_POST["title"],
            "price" => $_POST["price"],
            "description" => $_POST["description"]
        ];
        $this->toy->save($data);
        header("Location: /toys");
        exit;
    }
    public function delete($id)
    {
        $this->Toy->delete($id);
        header("Location: /toys");
        exit;
    }
    public function edit($id)
    {
        $toy = $this->Toy->find($id);
        $this->render("edit", compact("toy"));

    }
    public function update($id)
    {
        $toy = $this->Toy->find($id);
        $data = [
            "title" => $_POST["title"],
            "price" => $_POST["price"],
            "description" => $_POST["description"]
        ];
        $this->toy->update($id, $data);
        header("Location: /toys");
        exit;
    }
}
