<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_users_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function get_all_users() {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('users')->result();
    }
    
    public function insert_user($data) {
        return $this->db->insert('users', $data);
    }
    
    public function delete_user($id) {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }
    
    public function get_all_admissions() {
        return $this->db->get('admissions')->result();
    }
    
    public function get_all_courses() {
        $this->db->order_by('code', 'ASC');
        return $this->db->get('courses')->result();
    }
    
    public function get_course($code) {
        $this->db->where('code', $code);
        return $this->db->get('courses')->row();
    }
    
    public function insert_course($data) {
        return $this->db->insert('courses', $data);
    }
    
    public function update_course($code, $data) {
        $this->db->where('code', $code);
        return $this->db->update('courses', $data);
    }
    
    public function delete_course($id) {
        $this->db->where('id', $id);
        return $this->db->delete('courses');
    }
    
    public function get_all_enrollments() {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('enrollments')->result();
    }
    
    public function get_students() {
        $this->db->where('role', 'STUDENT');
        return $this->db->get('users')->result();
    }
    
    public function get_school_years() {
        return $this->db->get('school_year')->result();
    }
    
    public function get_enrollment($id) {
        $this->db->where('id', $id);
        return $this->db->get('enrollments')->row();
    }
    
    public function insert_enrollment($data) {
        return $this->db->insert('enrollments', $data);
    }
    
    public function update_enrollment($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('enrollments', $data);
    }
    
    public function delete_enrollment($id) {
        $this->db->where('id', $id);
        return $this->db->delete('enrollments');
    }
    
    public function get_student_payments() {
        $this->db->select('p.*, u.fullname');
        $this->db->from('payments p');
        $this->db->join('users u', 'p.student_id = u.id');
        $this->db->order_by('p.created_at', 'DESC');
        return $this->db->get()->result();
    }
    
    public function get_instructor_assignments() {
        $this->db->select('ia.*, u.fullname, c.code');
        $this->db->from('instructor_assignments ia');
        $this->db->join('users u', 'ia.instructor_id = u.id');
        $this->db->join('courses c', 'ia.course_id = c.id');
        return $this->db->get()->result();
    }
    
    public function get_all_notifications() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('notifications')->result();
    }
    
    public function delete_notification($id) {
        $this->db->where('id', $id);
        return $this->db->delete('notifications');
    }
    
    public function mark_as_read($id) {
        $this->db->where('id', $id);
        $this->db->update('notifications', ['is_read' => 1]);
    }
    
    public function insert_notification($data) {
        return $this->db->insert('notifications', $data);
    }
    
    public function get_users_by_role($role) {
        $this->db->where('role', $role);
        return $this->db->get('users')->result();
    }
    
    public function get_student($id) {
        $this->db->where('id', $id);
        return $this->db->get('users')->row();
    }
    
    public function get_current_fhe($student_id) {
        // Placeholder - implement based on DB structure
        return [];
    }
    
    public function get_previous_fhe($student_id) {
        // Placeholder - implement based on DB structure
        return [];
    }
    
    public function get_total_fhe_amount($student_id, $school_year_id) {
        // Placeholder
        return 0;
    }
}

