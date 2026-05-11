<?php
class CustomerDashboardController extends Controller {
    public function __construct() {
        // Apply Middleware
        AuthCustomerMiddleware::check();
    }

    public function index() {
        $data = [
            'title' => 'Customer Portal'
        ];
        $this->view('customer/dashboard', $data);
    }
}
