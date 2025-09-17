<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\HttpResponseHelper;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamList;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class  DashboardController extends Controller
{
    public function index()
    {
        try {
            $examIdList = Exam::pluck('exam_id')->toArray();
            // count exam 
            $listofExamCount =  Exam::count();
            //   find which exam are done 
            $examDoneMinOneUser = ExamList::whereIn('exam_id', $examIdList)->count();
            //    people who are participent in exam ccount 
            $examHowManyDid = ExamList::distinct('user_id')->count('user_id'); 
            $startDate = Carbon::now()->subMonths(11)->startOfMonth(); 
            $examMonthlyList = DB::table('exams')
                ->selectRaw('DATE_FORMAT(created_at, "%M") as month_name, COUNT(*) as total_exams')
                ->where('created_at', '>=', $startDate)
                ->groupBy('month_name')
                ->orderByRaw('MIN(created_at)')
                ->get();
            $topExams = DB::table('exam_lists')
                ->select('exams.exam_id', 'exams.exam_name','exams.total_marks','exams.total_questions','exams.thumbnail','exams.category_id','exams.duration','exams.status', DB::raw('COUNT(DISTINCT exam_lists.user_id) as user_count'))
                ->join('exams', 'exam_lists.exam_id', '=', 'exams.exam_id')
                ->groupBy('exam_lists.exam_id', 'exams.exam_id', 'exams.exam_name','exams.total_marks','exams.total_questions','exams.thumbnail','exams.category_id','exams.duration','exams.status')
                ->orderByDesc('user_count')
                ->limit(10)
                ->get();
            $data = [
                'examCount' => $listofExamCount,
                'exam_done' => $examDoneMinOneUser,
                'exam_not_done' => $listofExamCount - $examDoneMinOneUser,
                'exam_participent_count' => $examHowManyDid,
                'latest_exam' => $examMonthlyList,
                '$topExams' => $topExams 
            ];
            return HttpResponseHelper::successResponse("Categories list successfully", $data, 200);
        } catch (\Throwable $th) {
            return HttpResponseHelper::errorResponse([$th->getMessage()], 500);
        }
    }
}
