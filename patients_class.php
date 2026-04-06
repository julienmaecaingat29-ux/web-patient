<?php
require_once 'rec.php';

class Patient
{
    private $con;

    public function __construct($db)
    {
        $this->con = $db;
    }

    public function getAll()
    {
        $stmt = $this->con->prepare("SELECT * FROM patients ORDER BY last_name, first_name");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->con->prepare("SELECT * FROM patients WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function add($first_name, $middle_name, $last_name, $suffix, $email, $mobile, $address, $birthdate, $gender)
    {
        $stmt = $this->con->prepare("INSERT INTO patients 
            (first_name, middle_name, last_name, suffix, email, mobile, address, birthdate, gender) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$first_name, $middle_name, $last_name, $suffix, $email, $mobile, $address, $birthdate, $gender]);
    }

    public function update($id, $first_name, $middle_name, $last_name, $suffix, $email, $mobile, $address, $birthdate, $gender)
    {
        $stmt = $this->con->prepare("UPDATE patients SET 
            first_name=?, middle_name=?, last_name=?, suffix=?, email=?, mobile=?, address=?, birthdate=?, gender=?
            WHERE id=?");
        return $stmt->execute([$first_name, $middle_name, $last_name, $suffix, $email, $mobile, $address, $birthdate, $gender, $id]);
    }

    public function delete($id)
    {
        $stmt = $this->con->prepare("DELETE FROM patients WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function renderTableRows()
    {
        $patients = $this->getAll();
        $html = '';
        foreach ($patients as $p) {
            $html .= '<tr>';
            $html .= '<td>' . $p['id'] . '</td>';
            $html .= '<td>' . $p['first_name'] . '</td>';
            $html .= '<td>' . $p['middle_name'] . '</td>';
            $html .= '<td>' . $p['last_name'] . '</td>';
            $html .= '<td>' . $p['suffix'] . '</td>';
            $html .= '<td>' . $p['email'] . '</td>';
            $html .= '<td>' . $p['mobile'] . '</td>';
            $html .= '<td>' . $p['address'] . '</td>';
            $html .= '<td>' . $p['birthdate'] . '</td>';
            $html .= '<td>' . $p['gender'] . '</td>';
            $html .= '<td>' . $p['created_at'] . '</td>';
            $html .= '<td>';
            $html .= '<a href="patients_view.php?id=' . $p['id'] .'" class="btn btn-info btn-sm">View</a> ';
            $html .= '<a href="patients_edit.php?id=' . $p['id'] . '" class="btn btn-warning btn-sm">Edit</a> ';
            $html .= '<a href="patients_handler.php?action=delete&id=' . $p['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure?\')">Delete</a>';
            $html .= '</td>';
            $html .= '</tr>';
        }
        return $html;
    }
}

// Initialize Patient class
function getPatient()
{
    $db = new Database();
    return new Patient($db->initConnection());
}
?>