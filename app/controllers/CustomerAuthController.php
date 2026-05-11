<?php
class CustomerAuthController extends Controller {
    private $customerModel;

    public function __construct() {
        $this->customerModel = $this->model('CustomerModel');
    }

    public function login() {
        AuthCustomerMiddleware::redirectIfAuthenticated();

        // Check for POST
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            $identifier = trim($_POST['identifier']); // Can be customer_id or email
            $password = trim($_POST['password']);

            $loggedInCustomer = $this->customerModel->login($identifier, $password);

            if ($loggedInCustomer) {
                // Create session
                $this->createCustomerSession($loggedInCustomer);
            } else {
                // Return to login with error
                $data = [
                    'identifier' => $identifier,
                    'error' => 'ID Pelanggan atau Password salah'
                ];
                $this->view('auth/customer-login', $data);
            }
        } else {
            // Init data
            $data = [
                'identifier' => '',
                'error' => ''
            ];
            // Load view
            $this->view('auth/customer-login', $data);
        }
    }

    public function createCustomerSession($customer) {
        $_SESSION['customer_logged_in'] = true;
        $_SESSION['customer_id'] = $customer->id;
        $_SESSION['customer_code'] = $customer->customer_id;
        $_SESSION['customer_name'] = $customer->name;
        $_SESSION['role'] = 'customer';
        
        header('Location: ' . URLROOT . '/CustomerDashboardController');
    }

    public function logout() {
        unset($_SESSION['customer_logged_in']);
        unset($_SESSION['customer_id']);
        unset($_SESSION['customer_code']);
        unset($_SESSION['customer_name']);
        unset($_SESSION['role']);
        session_destroy();
        header('Location: ' . URLROOT . '/CustomerAuthController/login');
    }
}
