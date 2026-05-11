<?php
class AdminCustomerController extends Controller {
    private $customerModel;

    public function __construct() {
        // Apply Middleware
        AuthAdminMiddleware::check();
        $this->customerModel = $this->model('CustomerModel');
    }

    public function index() {
        $customers = $this->customerModel->getAll();
        
        $data = [
            'title' => 'Manajemen Pelanggan',
            'customers' => $customers
        ];
        
        $this->view('admin/customer/index', $data);
    }

    public function create() {
        $data = [
            'title' => 'Tambah Pelanggan',
            'customer_id' => $this->customerModel->generateCustomerId(),
            'packages' => $this->model('PackageModel')->getAll(),
            'routers' => [
                (object)['id' => 1, 'name' => 'Router Pusat - CCR1009'],
                (object)['id' => 2, 'name' => 'Router Cabang - RB450G']
            ]
        ];
        
        $this->view('admin/customer/create', $data);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'customer_id' => trim($_POST['customer_id']),
                'name' => trim($_POST['name']),
                'whatsapp' => trim($_POST['whatsapp']),
                'username' => trim($_POST['username']),
                'password' => password_hash(trim($_POST['password']), PASSWORD_DEFAULT),
                'address' => trim($_POST['address']),
                'latitude' => trim($_POST['latitude']),
                'longitude' => trim($_POST['longitude']),
                'package_id' => trim($_POST['package_id']),
                'custom_price' => !empty($_POST['custom_price']) ? trim($_POST['custom_price']) : null,
                'pppoe_username' => trim($_POST['pppoe_username']),
                'pppoe_password' => trim($_POST['pppoe_password']),
                'router_id' => trim($_POST['router_id']),
                'installation_date' => trim($_POST['installation_date']),
                'due_date' => trim($_POST['due_date']),
                'status' => trim($_POST['status']),
                'photo_profile' => null,
                'photo_ktp' => null
            ];

            // Handle file uploads
            $uploadDir = APPROOT . '/../public/uploads/customers/';
            
            if (isset($_FILES['photo_profile']) && $_FILES['photo_profile']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['photo_profile']['name'], PATHINFO_EXTENSION);
                $filename = 'profile_' . time() . '_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['photo_profile']['tmp_name'], $uploadDir . 'profile/' . $filename)) {
                    $data['photo_profile'] = $filename;
                }
            }
            
            if (isset($_FILES['photo_ktp']) && $_FILES['photo_ktp']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['photo_ktp']['name'], PATHINFO_EXTENSION);
                $filename = 'ktp_' . time() . '_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['photo_ktp']['tmp_name'], $uploadDir . 'ktp/' . $filename)) {
                    $data['photo_ktp'] = $filename;
                }
            }

            if ($this->customerModel->create($data)) {
                // Redirect on success
                header('Location: ' . URLROOT . '/AdminCustomerController');
                exit;
            } else {
                die('Something went wrong.');
            }
        } else {
            header('Location: ' . URLROOT . '/AdminCustomerController/create');
            exit;
        }
    }

    public function edit($id) {
        $customer = $this->customerModel->getById($id);
        
        if (!$customer) {
            header('Location: ' . URLROOT . '/AdminCustomerController');
            exit;
        }

        $data = [
            'title' => 'Edit Pelanggan',
            'customer' => $customer,
            'packages' => $this->model('PackageModel')->getAll(),
            'routers' => [
                (object)['id' => 1, 'name' => 'Router Pusat - CCR1009'],
                (object)['id' => 2, 'name' => 'Router Cabang - RB450G']
            ]
        ];
        
        $this->view('admin/customer/edit', $data);
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'whatsapp' => trim($_POST['whatsapp']),
                'username' => trim($_POST['username']),
                'address' => trim($_POST['address']),
                'latitude' => trim($_POST['latitude']),
                'longitude' => trim($_POST['longitude']),
                'package_id' => trim($_POST['package_id']),
                'custom_price' => !empty($_POST['custom_price']) ? trim($_POST['custom_price']) : null,
                'pppoe_username' => trim($_POST['pppoe_username']),
                'pppoe_password' => trim($_POST['pppoe_password']),
                'router_id' => trim($_POST['router_id']),
                'installation_date' => trim($_POST['installation_date']),
                'due_date' => trim($_POST['due_date']),
                'status' => trim($_POST['status'])
            ];

            // Only update password if provided
            if (!empty($_POST['password'])) {
                $password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);
                $this->customerModel->updatePassword($id, $password);
            }

            // Handle file uploads
            $uploadDir = APPROOT . '/../public/uploads/customers/';
            $photo_profile = null;
            $photo_ktp = null;
            
            if (isset($_FILES['photo_profile']) && $_FILES['photo_profile']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['photo_profile']['name'], PATHINFO_EXTENSION);
                $filename = 'profile_' . time() . '_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['photo_profile']['tmp_name'], $uploadDir . 'profile/' . $filename)) {
                    $photo_profile = $filename;
                }
            }
            
            if (isset($_FILES['photo_ktp']) && $_FILES['photo_ktp']['error'] === UPLOAD_ERR_OK) {
                $ext = pathinfo($_FILES['photo_ktp']['name'], PATHINFO_EXTENSION);
                $filename = 'ktp_' . time() . '_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['photo_ktp']['tmp_name'], $uploadDir . 'ktp/' . $filename)) {
                    $photo_ktp = $filename;
                }
            }

            if ($photo_profile || $photo_ktp) {
                $this->customerModel->updatePhotos($id, $photo_profile, $photo_ktp);
            }

            if ($this->customerModel->update($data)) {
                header('Location: ' . URLROOT . '/AdminCustomerController');
                exit;
            } else {
                die('Something went wrong.');
            }
        } else {
            header('Location: ' . URLROOT . '/AdminCustomerController/edit/' . $id);
            exit;
        }
    }

    public function show($id) {
        $customer = $this->customerModel->getById($id);
        
        if (!$customer) {
            header('Location: ' . URLROOT . '/AdminCustomerController');
            exit;
        }

        $data = [
            'title' => 'Detail Pelanggan',
            'customer' => $customer,
            // Provide dummy text for the joined entities
            'package_name' => 'Paket Bronze 10 Mbps', // Dummy
            'router_name' => 'Router Pusat - CCR1009' // Dummy
        ];
        
        $this->view('admin/customer/show', $data);
    }

    public function delete($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $customer = $this->customerModel->getById($id);
            if ($customer) {
                // Delete files if they exist
                $uploadDir = APPROOT . '/../public/uploads/customers/';
                if ($customer->photo_profile && file_exists($uploadDir . 'profile/' . $customer->photo_profile)) {
                    unlink($uploadDir . 'profile/' . $customer->photo_profile);
                }
                if ($customer->photo_ktp && file_exists($uploadDir . 'ktp/' . $customer->photo_ktp)) {
                    unlink($uploadDir . 'ktp/' . $customer->photo_ktp);
                }

                if ($this->customerModel->delete($id)) {
                    header('Location: ' . URLROOT . '/AdminCustomerController');
                    exit;
                } else {
                    die('Something went wrong.');
                }
            }
        }
        header('Location: ' . URLROOT . '/AdminCustomerController');
        exit;
    }
}
