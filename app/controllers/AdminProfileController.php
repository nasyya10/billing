<?php
class AdminProfileController extends Controller {

    public function __construct() {
        AuthAdminMiddleware::check();
    }

    /**
     * Halaman utama profile admin + status koneksi MikroTik
     */
    public function index() {
        // Test koneksi MikroTik secara langsung saat halaman dimuat
        $mikrotikService = new MikrotikService();
        $mtResult        = $mikrotikService->testConnection(null); // dari config.php

        // Cek juga apakah ada router di database
        $routerModel = $this->model('MikrotikRouterModel');
        $dbRouters   = $routerModel->getAll();

        $data = [
            'title'      => 'Profil & Sistem',
            'mtResult'   => $mtResult,
            'dbRouters'  => $dbRouters,
            'adminName'  => $_SESSION['user_name']  ?? 'Administrator',
            'adminRole'  => $_SESSION['role']        ?? 'admin',
        ];

        $this->view('admin/profile/index', $data);
    }

    /**
     * AJAX — Re-test koneksi MikroTik dari config
     */
    public function testMikrotik() {
        header('Content-Type: application/json');

        $mikrotikService = new MikrotikService();
        $result          = $mikrotikService->testConnection(null);

        // Tambahkan timestamp
        $result['checked_at'] = date('d M Y, H:i:s');

        echo json_encode($result);
        exit;
    }

    /**
     * AJAX — Test koneksi ke router tertentu dari DB
     */
    public function testRouter($id) {
        header('Content-Type: application/json');

        $mikrotikService = new MikrotikService();
        $result          = $mikrotikService->testConnection($id);
        $result['checked_at'] = date('d M Y, H:i:s');

        echo json_encode($result);
        exit;
    }
}
