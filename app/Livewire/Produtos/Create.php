<?php

namespace App\Livewire\Produtos;

use App\Models\produtos;
use Livewire\Component;

class Create extends Component
{
   public $produtos;
   public $nome;
   public $quantidade_estoque;
   public $data_vencimento;
 
    public function store()
    {
        produtos::create([
            'produtos' => $this->produtos,
            'nome' => $this->nome,
            'quantidade_estoque' => $this->quantidade_estoque,
            'data_vencimento' => $this->data_vencimento
        ]);
 
          session()->flash('status', 'produto foi cadastrado com sucesso');
 
        $this->redirect('/posts');
        return redirect()->to('/posts');
    }
    public function render()
    {
        return view('livewire.produtos.create');
    }
}
