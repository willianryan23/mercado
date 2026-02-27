<?php
class Produto_model extends CI_Model {
    
    public function get_all()
    {
        return $this->db->order_by('id', 'DESC')->get('produtos')->result();
    }
    
    public function get($id)
    {
        return $this->db->get_where('produtos', ['id' => $id])->row();
    }
    
    public function insert($data) { return $this->db->insert('produtos', $data); }
    public function update($id, $data) { 
        return $this->db->where('id', $id)->update('produtos', $data); 
    }
    public function delete($id) { 
        return $this->db->where('id', $id)->delete('produtos'); 
    }
}
