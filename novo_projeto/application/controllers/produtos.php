<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produtos extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Produto_model', 'produto');
    }

    // LISTAR
    public function index()
    {
        $data['titulo'] = 'Lista de Produtos';
        $data['produtos'] = $this->produto->get_all();

        $this->load->view('layout/header', $data);     
        $this->load->view('produtos/index', $data);
        $this->load->view('layout/footer', $data);
    }

    // CADASTRAR
    public function create()
    {
        if ($this->input->post()) {
            $this->produto->insert($this->input->post());
            redirect('produtos');
        }
        
        $data['titulo'] = 'Cadastrar Produto';         
        $this->load->view('layout/header', $data);
        $this->load->view('produtos/form', $data);
        $this->load->view('layout/footer', $data);
    }


    // EDITAR
    public function edit($id)
    {
        $produto = $this->produto->get($id);
        if (!$produto) show_404();

        if ($this->input->post()) {
            $this->produto->update($id, $this->input->post());
            redirect('produtos');
        }
        
        $data['titulo'] = 'Editar Produto';           
        $data['produto'] = $produto;
        $this->load->view('layout/header', $data);
        $this->load->view('produtos/form', $data);
        $this->load->view('layout/footer', $data);
    }


    // EXCLUIR
    public function delete($id)
    {
        $this->produto->delete($id);
        redirect('produtos');
    }
}
