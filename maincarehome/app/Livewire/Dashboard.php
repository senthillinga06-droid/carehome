<?php

namespace App\Livewire;

use App\Models\Response;
use Livewire\Component;
use Livewire\Attributes\Title;

class Dashboard extends Component
{
    public $sum;
    public $service = 0;
    public $q_type;
    public $q3_1;
    public $q3_2;
    public $q3_3;
    public $q3_4;
    public $q3_5;
    public $q4_1;
    public $q4_2;
    public $q4_3;
    public $q4_4;
    public $q4_5;
    public $q5_1;
    public $q5_2;
    public $q5_3;
    public $q5_4;
    public $q5_5;
    public $q6_1;
    public $q6_2;
    public $q6_3;
    public $q6_4;
    public $q6_5;
    public $q7_1;
    public $q7_2;
    public $q7_3;
    public $q7_4;
    public $q7_5;
    public $q8_1;
    public $q8_2;
    public $q8_3;
    public $q8_4;
    public $q8_5;
    public $q9_1;
    public $q9_2;
    public $q9_3;
    public $q9_4;
    public $q9_5;
    public $q10_1;
    public $q10_2;
    public $q10_3;
    public $q10_4;
    public $q10_5;
    public $q11_1;
    public $q11_2;
    public $q11_3;
    public $q11_4;
    public $q11_5;
    public $q12_1;
    public $q12_2;
    public $q12_3;
    public $q12_4;
    public $q12_5;
    public $q13_1;
    public $q13_2;
    public $q13_3;
    public $q13_4;
    public $q13_5;
    public $q14_1;
    public $q14_2;
    public $q14_3;
    public $q14_4;
    public $q14_5;
    public $q15_1;
    public $q15_2;
    public $q15_3;
    public $q15_4;
    public $q15_5;
    public $q16_1;
    public $q16_2;
    public $q16_3;
    public $q16_4;
    public $q16_5;
    public $q17_1;
    public $q17_2;
    public $q17_3;
    public $q17_4;
    public $q17_5;
    public $q18_1;
    public $q18_2;
    public $q18_3;
    public $q18_4;
    public $q18_5;
    public $q19_1;
    public $q19_2;
    public $q19_3;
    public $q19_4;
    public $q19_5;
    public $q20_1;
    public $q20_2;
    public $q20_3;
    public $q20_4;
    public $q20_5;
    public $q21_1;
    public $q21_2;
    public $q21_3;
    public $q21_4;
    public $q21_5;
    public $q22_1;
    public $q22_2;
    public $q22_3;
    public $q22_4;
    public $q22_5;
    public $q28_1;
    public $q28_2;
    public $q28_3;
    public $q28_4;
    public $q29_1;
    public $q29_2;
    public $q29_3;
    public $q29_4;
    public $q30_1;
    public $q30_2;
    public $q30_3;
    public $q30_4;
    public $q31_1;
    public $q31_2;
    public $q31_3;
    public $q31_4;
    public $q36_1;
    public $q36_2;
    public $q36_3;
    public $q36_4;
    public $q37_1;
    public $q37_2;
    public $q37_3;
    public $q37_4;
    public $q38_1;
    public $q38_2;
    public $q38_3;
    public $q38_4;
    public $q39_1;
    public $q39_2;
    public $q39_3;
    public $q39_4;
    #[Title('Dashboard')]
    public function mount(){
        $this->q_type = "staff";
        
    }
    public function render()
    {
        $this->sum = Response::where('type',$this->q_type)
        ->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q3_1 = Response::where('q3',"Strongly Agree")
        ->where('type',$this->q_type)
        ->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q3_2 = Response::where('q3',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q3_3 = Response::where('q3',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q3_4 = Response::where('q3',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q3_5 = Response::where('q3',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q4_1 = Response::where('q4',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q4_2 = Response::where('q4',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q4_3 = Response::where('q4',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q4_4 = Response::where('q4',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q4_5 = Response::where('q4',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q5_1 = Response::where('q5',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q5_2 = Response::where('q5',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q5_3 = Response::where('q5',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q5_4 = Response::where('q5',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q5_5 = Response::where('q5',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q6_1 = Response::where('q6',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q6_2 = Response::where('q6',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q6_3 = Response::where('q6',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q6_4 = Response::where('q6',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q6_5 = Response::where('q6',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q7_1 = Response::where('q7',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q7_2 = Response::where('q7',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q7_3 = Response::where('q7',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q7_4 = Response::where('q7',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q7_5 = Response::where('q7',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q8_1 = Response::where('q8',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q8_2 = Response::where('q8',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q8_3 = Response::where('q8',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q8_4 = Response::where('q8',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q8_5 = Response::where('q8',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q9_1 = Response::where('q9',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q9_2 = Response::where('q9',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q9_3 = Response::where('q9',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q9_4 = Response::where('q9',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q9_5 = Response::where('q9',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q10_1 = Response::where('q10',1)->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q10_2 = Response::where('q10',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q10_3 = Response::where('q10',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q10_4 = Response::where('q10',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q10_5 = Response::where('q10',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q11_1 = Response::where('q11',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q11_2 = Response::where('q11',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q11_3 = Response::where('q11',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q11_4 = Response::where('q11',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q11_5 = Response::where('q11',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q12_1 = Response::where('q12',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q12_2 = Response::where('q12',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q12_3 = Response::where('q12',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q12_4 = Response::where('q12',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q12_5 = Response::where('q12',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q13_1 = Response::where('q13',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q13_2 = Response::where('q13',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q13_3 = Response::where('q13',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q13_4 = Response::where('q13',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q13_5 = Response::where('q13',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q14_1 = Response::where('q14',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q14_2 = Response::where('q14',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q14_3 = Response::where('q14',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q14_4 = Response::where('q14',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q14_5 = Response::where('q14',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q15_1 = Response::where('q15',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q15_2 = Response::where('q15',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q15_3 = Response::where('q15',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q15_4 = Response::where('q15',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q15_5 = Response::where('q15',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q16_1 = Response::where('q16',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q16_2 = Response::where('q16',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q16_3 = Response::where('q16',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q16_4 = Response::where('q16',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q16_5 = Response::where('q16',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q17_1 = Response::where('q17',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q17_2 = Response::where('q17',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q17_3 = Response::where('q17',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q17_4 = Response::where('q17',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q17_5 = Response::where('q17',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q18_1 = Response::where('q18',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q18_2 = Response::where('q18',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q18_3 = Response::where('q18',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q18_4 = Response::where('q18',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q18_5 = Response::where('q18',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q19_1 = Response::where('q19',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q19_2 = Response::where('q19',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q19_3 = Response::where('q19',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q19_4 = Response::where('q19',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q19_5 = Response::where('q19',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q20_1 = Response::where('q20',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q20_2 = Response::where('q20',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q20_3 = Response::where('q20',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q20_4 = Response::where('q20',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q20_5 = Response::where('q20',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q21_1 = Response::where('q21',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q21_2 = Response::where('q21',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q21_3 = Response::where('q21',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q21_4 = Response::where('q21',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q21_5 = Response::where('q21',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q22_1 = Response::where('q22',"Strongly Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q22_2 = Response::where('q22',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q22_3 = Response::where('q22',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q22_4 = Response::where('q22',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q22_5 = Response::where('q22',"Strongly Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
    
       
    if($this->q_type == "staff"){
        $this->q28_1 = Response::where('q28',"Regularly")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q28_2 = Response::where('q28',"Occasionally")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q28_3 = Response::where('q28',"Rarely")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q28_4 = Response::where('q28',"Never")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q29_1 = Response::where('q29',"Excellent")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q29_2 = Response::where('q29',"Good")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q29_3 = Response::where('q29',"Not Very")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q29_4 = Response::where('q29',"Not at all")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q30_1 = Response::where('q30',"Definitely")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q30_2 = Response::where('q30',"Mostly")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q30_3 = Response::where('q30',"Not really")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q30_4 = Response::where('q30',"Not at all")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q31_1 = Response::where('q31',"Very Much")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q31_2 = Response::where('q31',"Somewhat")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q31_3 = Response::where('q31',"Not Very")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q31_4 = Response::where('q31',"Not at all")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q36_1 = Response::where('q36',"Regularly")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q36_2 = Response::where('q36',"Occasionally")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q36_3 = Response::where('q36',"Rarely")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q36_4 = Response::where('q36',"Never")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q37_1 = Response::where('q37',"Regularly")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q37_2 = Response::where('q37',"Occasionally")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q37_3 = Response::where('q37',"Rarely")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q37_4 = Response::where('q37',"Never")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q38_1 = Response::where('q38',"Regularly")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q38_2 = Response::where('q38',"Occasionally")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q38_3 = Response::where('q38',"Rarely")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q38_4 = Response::where('q38',"Never")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        }
        elseif($this->q_type == "user"){
            $this->q39_1 = Response::where('q39',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
            $this->q39_2 = Response::where('q39',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
            $this->q39_3 = Response::where('q39',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
            $this->q39_4 = Response::where('q39',"N/A")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        }
        else{
        $this->q28_1 = Response::where('q28',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q28_2 = Response::where('q28',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q28_3 = Response::where('q28',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q28_4 = Response::where('q28',"N/A")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q29_1 = Response::where('q29',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q29_2 = Response::where('q29',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q29_3 = Response::where('q29',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q29_4 = Response::where('q29',"N/A")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q30_1 = Response::where('q30',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q30_2 = Response::where('q30',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q30_3 = Response::where('q30',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q30_4 = Response::where('q30',"N/A")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q31_1 = Response::where('q31',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q31_2 = Response::where('q31',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q31_3 = Response::where('q31',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q31_4 = Response::where('q31',"N/A")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q36_1 = Response::where('q36',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q36_2 = Response::where('q36',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q36_3 = Response::where('q36',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q36_4 = Response::where('q36',"N/A")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q37_1 = Response::where('q37',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q37_2 = Response::where('q37',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q37_3 = Response::where('q37',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q37_4 = Response::where('q37',"N/A")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q38_1 = Response::where('q38',"Agree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q38_2 = Response::where('q38',"Unsure")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q38_3 = Response::where('q38',"Disagree")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        $this->q38_4 = Response::where('q38',"N/A")->where('type',$this->q_type)->when($this->service, function ($query) {
        return $query->where('q1', $this->service);
    })->count();
        }
        return view('livewire.dashboard')->extends('layout');
    }
    
    public function change($value){
        $this->q_type = $value;
    }
}
