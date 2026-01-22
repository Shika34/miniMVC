<?php

class Products extends Controller
{
    public function __construct()
    {
        $this->loadModel("Product");
    }
    public function index()
    {
        $products = $this->Product->getAll();
        $this->render("index", compact("products"));

    }
    public function getById($id)
    {
        $product = $this->Product->find($id);
        $this->render("details", compact("product"));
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
        $this->Product->save($data);
        header("Location: /products");
        exit;
    }
    public function delete($id)
    {
        $this->Product->delete($id);
        header("Location: /products");
        exit;
    }
    public function edit($id)
    {
        $product = $this->Product->find($id);
        $this->render("edit", compact("product"));

    }
    public function update($id)
    {
        $product = $this->Product->find($id);
        $data = [
            "title" => $_POST["title"],
            "price" => $_POST["price"],
            "description" => $_POST["description"]
        ];
        $this->Product->update($id, $data);
        header("Location: /products");
        exit;
    }
}