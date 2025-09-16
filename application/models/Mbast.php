<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mbast extends CI_Model{

  public function __construct()
  {
    parent::__construct();
    //Codeigniter : Write Less Do More
  }

  public function ceknum($username,$password)
	{
    $db2 = $this->load->database('db2', TRUE);
		$this->db->where('username', $username);
		$this->db->where('password', $password);
		$q = $db2->get('user');
		return $q;
	}

  public function GetBast()
  {
    $j = $this->db->query('
              SELECT no,
              bast_no,
              SUBSTRING_INDEX(SUBSTRING_INDEX(path, "/", 6), "/",-1) as vendor,
              REPLACE(SUBSTRING_INDEX(SUBSTRING_INDEX(path, "/", -1), ")",1),"(","") as bapuat
              FROM bast GROUP BY (bast_no)
              ');
    return $j->result();
  }

  public function AddBast($data)
  {
    $this->db->insert('bast', $data);
    return $this->db->insert_id();
  }

  public function ShowPrs($value)
  {
    $this->db->from('bast');
    $this->db->where('type','prs');
    $this->db->where('bast_no',$value);
    $query = $this->db->get();
    return $query->result();
  }

  public function ShowQcs($value)
  {
    $this->db->from('bast');
    $this->db->where('type','qcs');
    $this->db->where('bast_no',$value);
    $query = $this->db->get();
    return $query->result();
  }

  public function DeleteB($value)
  {
    $this->db->where('bast_no',$value);
    $this->db->delete('bast');
  }
}
