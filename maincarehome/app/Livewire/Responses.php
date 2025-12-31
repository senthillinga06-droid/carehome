<?php

namespace App\Livewire;

use App\Models\Response;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

class Responses extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $query;
    public $service = 0;
    public $resp_type;
    public function mount($type = null){
        $this->resp_type = $type;
    }
    #[Title('All Responses')]
    public function render()
    {
        if(is_null($this->query)){
            if($this->resp_type == null){
            $responses = Response::orderBy('created_at','desc')->when($this->service, function ($query) {
        return $query->where('q1','like', "%{$this->service}%");
    })->paginate(10);
        }else{
            //dd($this->resp_type);
            $responses = Response::where('type',$this->resp_type)->orderBy('created_at','desc')->when($this->service, function ($query) {
        return $query->where('q1','like', "%{$this->service}%");
    })->paginate(10);
        }
        }else{
            if($this->resp_type == null){
            $responses = Response::where('full_name','LIKE','%'.$this->query.'%')->orderBy('created_at','desc')->when($this->service, function ($query) {
        return $query->where('q1','like', "%{$this->service}%");
    })->paginate(10);
            }else{
            //dd($this->resp_type);
            $responses = Response::where('type',$this->resp_type)->where('full_name','LIKE','%'.$this->query.'%')->orderBy('created_at','desc')->when($this->service, function ($query) {
        return $query->where('q1','like', "%{$this->service}%");
    })->paginate(10);
            }
        }
        
        return view('livewire.responses', [
            'responses' => $responses,  // Pass paginated data to the view
        ])->extends('layout');
    }
    public function deleteResponse(Response $response){
        $response->delete();
        $this->responses = Response::all();
    }
    public function updatedQuery(){
        $this->resetPage();
    }
    
    public function change($value){
        $this->resp_type = $value;
        return redirect('responses/'.$value);
    }
}
