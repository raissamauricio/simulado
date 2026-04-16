<?php

namespace App\Livewire\Produtos;

use App\Models\produtos;
use Livewire\Component;

class Edit extends Component
{

    public $produtos;
    public $nome;
    public $quantidade_estoque;
    public $data_vencimento;
 
    public function mount(produtos $post)
    {
        $this->produtos = $post->produtos;
        $this->nome = $post->nome;
        $this->quantidade_estoque = $post->quantidade_estoque;
        $this->data_vencimento = $post -> data_vencimento;
    }


    public function render()
    {
        return view('livewire.produtos.edit');
    }
}
