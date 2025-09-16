<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('Mbast');
    $this->load->helper('form_helper');
    $this->load->helper('path');
  }

  function index()
  {
    $data = array(
			'page' => 'application/views/content/list.php',
			'm1' => 'class = active',
			'm2' => '',
			'm3' => '',
			'm4' => ''
		);
		$this->load->view('beranda_view',$data);
  }


  public function Enkrip($value)
  {
    //$data = 'Ini adalah teks yang akan dienkripsi';
    $encrypted_data = $this->encryption->encrypt($value);
    echo $encrypted_data;
  }

  public function GetBastData()
  {
    $data = $this->Mbast->GetBast();
    echo json_encode($data);
  }

  public function Uplot()
  {
    $data = array();
    $countfiles = count($_FILES['berkas']['name']);
    for($i=0 ; $i < $countfiles ; $i++)
    {
      $data['bast_no'] = $_POST['bast_no'];
      $data['filename'] = $_FILES['berkas']['name'][$i];
      $data['path'] = $_POST['path'];
      $data['type'] = $_POST['type'];
      $insert = $this->Mbast->AddBast($data);
    }
    echo json_encode(array("status" => true));
  }

  public function PrintPerso($value)
  {
    $result['data'] = $this->Mbast->ShowPrs($value);
    $this->load->view('printperso_v',$result);
  }

  public function PrintQc($value)
  {
    $result['data'] = $this->Mbast->ShowQcs($value);
    $this->load->view('printqc_v',$result);
  }

  public function deletebast($value)
  {
    $this->Mbast->DeleteB($value);
    echo json_encode(array("status" => true));
  }


}
