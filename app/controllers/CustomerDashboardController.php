<?php
class CustomerDashboardController extends Controller {
    private $invoiceModel;

    public function __construct() {
        // Apply Middleware
        AuthCustomerMiddleware::check();
        $this->invoiceModel = $this->model('InvoiceModel');
    }

    public function index() {
        $invoices = $this->invoiceModel->getInvoicesByCustomerId($_SESSION['customer_id']);
        
        $data = [
            'title' => 'Customer Portal',
            'invoices' => $invoices
        ];
        $this->view('customer/dashboard', $data);
    }
}
