<?php

class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
    }

    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }

        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            exit;
        }

        $this->view("orderdetails", [
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll()
        ]);
    }

    public function save() {
        $data = $_POST;
        $this->detailModel->create($data);

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . urlencode($data['order_num']));
        exit;
    }

    public function edit($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }

        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "details"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->detailModel->update($data);

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . urlencode($data['order_num']));
        exit;
    }

    public function delete($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
        $orderNum = $detail['fld_order_num'];
        $this->detailModel->delete($id);

        header("Location: " . BASE_URL . "orderdetailcontroller/index/" . urlencode($orderNum));
        exit;
    }

    public function invoice($orderNum = null) {
    if ($orderNum === null || $orderNum === '') {
        exit;
    }

    $order = $this->model("ordermodel")->readById($orderNum);
    if (!$order) {
        exit;
    }

    $detailModel = $this->model("orderdetailmodel");

    $this->view("invoice", [
        "order"   => $order,
        "details" => $detailModel->readByOrder($orderNum)
    ]);
}
}

?>