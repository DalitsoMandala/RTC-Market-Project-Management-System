<?php

namespace App\Livewire\Internal\Cip\TradeActivity;

use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Jantinnerezo\LivewireAlert\LivewireAlert;
class Upload extends Component
{
        use LivewireAlert;


    public function save(){

try{

}
catch(\Exception $e){
    session()->flash('error', $e->getMessage());
}
    }

    public function mount(){

    }


    public function render()
    {
        return view('livewire.internal.cip.trade-activity.upload');
    }
}
