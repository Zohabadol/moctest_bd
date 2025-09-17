<?php 
namespace App\Imports;

// use App\Models\Question;

use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel; 
use Illuminate\Support\Collection;
class QuestionImports  implements ToCollection 
{
    // public function model(array $row)
    // {
    //     return ([
    //         'question' => $row[0],
    //         'option_a' => $row[1],
    //         'option_b' => $row[2],
    //         'option_c' => $row[3],
    //         'option_d' => $row[4],
    //         'correct_answer' => $row[5],
    //     ]);
    // }
    public $data;

    public function collection(Collection $rows)
    {
        $this->data = $rows;
    }
}
