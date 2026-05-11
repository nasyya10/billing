<?php
class CustomerModel {
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Login customer
    public function login($customer_id_or_username, $password) {
        $this->db->query('SELECT * FROM customers WHERE customer_id = :identifier OR username = :identifier');
        $this->db->bind(':identifier', $customer_id_or_username);

        $row = $this->db->single();

        if ($row) {
            $hashed_password = $row->password;
            // Assuming password uses password_hash
            if (password_verify($password, $hashed_password)) {
                return $row;
            }
        }
        return false;
    }

    public function getAll() {
        $this->db->query('SELECT * FROM customers ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query('SELECT * FROM customers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function generateCustomerId() {
        $this->db->query('SELECT customer_id FROM customers ORDER BY id DESC LIMIT 1');
        $row = $this->db->single();
        if (!$row) {
            return 'CUST-0001';
        }
        $lastId = $row->customer_id;
        $num = (int) substr($lastId, 5);
        $num++;
        return 'CUST-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function create($data) {
        $this->db->query('INSERT INTO customers (customer_id, name, whatsapp, username, password, address, latitude, longitude, package_id, custom_price, pppoe_username, pppoe_password, router_id, installation_date, due_date, status, photo_profile, photo_ktp) VALUES (:customer_id, :name, :whatsapp, :username, :password, :address, :latitude, :longitude, :package_id, :custom_price, :pppoe_username, :pppoe_password, :router_id, :installation_date, :due_date, :status, :photo_profile, :photo_ktp)');

        $this->db->bind(':customer_id', $data['customer_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':whatsapp', $data['whatsapp']);
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':latitude', $data['latitude']);
        $this->db->bind(':longitude', $data['longitude']);
        $this->db->bind(':package_id', $data['package_id']);
        $this->db->bind(':custom_price', $data['custom_price']);
        $this->db->bind(':pppoe_username', $data['pppoe_username']);
        $this->db->bind(':pppoe_password', $data['pppoe_password']);
        $this->db->bind(':router_id', $data['router_id']);
        $this->db->bind(':installation_date', $data['installation_date']);
        $this->db->bind(':due_date', $data['due_date']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':photo_profile', $data['photo_profile']);
        $this->db->bind(':photo_ktp', $data['photo_ktp']);

        return $this->db->execute();
    }

    public function update($data) {
        $this->db->query('UPDATE customers SET name = :name, whatsapp = :whatsapp, username = :username, address = :address, latitude = :latitude, longitude = :longitude, package_id = :package_id, custom_price = :custom_price, pppoe_username = :pppoe_username, pppoe_password = :pppoe_password, router_id = :router_id, installation_date = :installation_date, due_date = :due_date, status = :status WHERE id = :id');

        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':whatsapp', $data['whatsapp']);
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':address', $data['address']);
        $this->db->bind(':latitude', $data['latitude']);
        $this->db->bind(':longitude', $data['longitude']);
        $this->db->bind(':package_id', $data['package_id']);
        $this->db->bind(':custom_price', $data['custom_price']);
        $this->db->bind(':pppoe_username', $data['pppoe_username']);
        $this->db->bind(':pppoe_password', $data['pppoe_password']);
        $this->db->bind(':router_id', $data['router_id']);
        $this->db->bind(':installation_date', $data['installation_date']);
        $this->db->bind(':due_date', $data['due_date']);
        $this->db->bind(':status', $data['status']);

        return $this->db->execute();
    }

    public function updatePhotos($id, $photo_profile, $photo_ktp) {
        $query = "UPDATE customers SET ";
        $updates = [];
        if ($photo_profile !== null) $updates[] = "photo_profile = :photo_profile";
        if ($photo_ktp !== null) $updates[] = "photo_ktp = :photo_ktp";
        
        if (empty($updates)) return true;
        
        $query .= implode(', ', $updates) . " WHERE id = :id";
        $this->db->query($query);
        $this->db->bind(':id', $id);
        if ($photo_profile !== null) $this->db->bind(':photo_profile', $photo_profile);
        if ($photo_ktp !== null) $this->db->bind(':photo_ktp', $photo_ktp);
        
        return $this->db->execute();
    }

    public function updatePassword($id, $password) {
        $this->db->query('UPDATE customers SET password = :password WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':password', $password);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query('DELETE FROM customers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
