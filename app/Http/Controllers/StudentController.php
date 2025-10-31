<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\StudentAddress;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function create()
    {
        $courses = Course::where('is_active', true)->get();
        return view('students.create', compact('courses'));
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|min:3|max:100',
                'email' => 'nullable|email|unique:students,email',
                'mobile' => [
                    'required',
                    'string',
                    'min:10',
                    'max:15',
                    'unique:students,mobile',
                    'regex:/^[0-9+\-\s]+$/'
                ],
                'course_id' => ['required', Rule::exists('courses','id')],
                'registration_date' => 'required|date|before_or_equal:today',
                'village' => 'required|array|min:1',
                'village.*' => 'required|string|min:2',
                'address' => 'required|array|min:1',
                'address.*' => 'required|string|min:5',
            ], [
                'name.required' => 'Please enter student name',
                'name.min' => 'Name must be at least 3 characters',
                'email.unique' => 'This email is already registered',
                'email.email' => 'Please enter a valid email address',
                'mobile.required' => 'Please enter mobile number',
                'mobile.min' => 'Mobile number must be at least 10 digits',
                'mobile.unique' => 'This mobile number is already registered',
                'mobile.regex' => 'Mobile number can only contain digits, +, - and spaces',
                'course_id.required' => 'Please select a course',
                'course_id.exists' => 'Selected course is not valid',
                'registration_date.required' => 'Please select registration date',
                'registration_date.before_or_equal' => 'Registration date cannot be in future',
                'village.*.required' => 'Village name is required',
                'village.*.min' => 'Village name must be at least 2 characters',
                'address.*.required' => 'Address is required',
                'address.*.min' => 'Address must be at least 5 characters'
            ], [
                'village.*.required' => 'Village field is required',
                'address.*.required' => 'Address field is required',
                'village.*.min' => 'Village must be at least 2 characters',
                'address.*.min' => 'Address must be at least 5 characters',
            ]);

            DB::beginTransaction();
            
            $student = Student::create([
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'mobile' => $data['mobile'],
                'course_id' => $data['course_id'],
                'registration_date' => $data['registration_date'],
                'status' => 'pending'
            ]);

            foreach ($data['village'] as $idx => $village) {
                if (!empty($village) || !empty($data['address'][$idx])) {
                    StudentAddress::create([
                        'student_id' => $student->id,
                        'village' => $village,
                        'address' => $data['address'][$idx]
                    ]);
                }
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Student registered successfully']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function index()
    {
        $courses = Course::all();
        return view('students.index', compact('courses'));
    }

    // AJAX filter endpoint that returns JSON list of students matching filters
    public function filter(Request $request)
    {
        $query = Student::with(['course', 'addresses'])
                       ->orderBy('created_at', 'desc');

        return DataTables::of($query)
            ->filter(function ($query) use ($request) {
                // Status filter
                if ($request->filled('status')) {
                    $query->where('status', $request->status);
                }
                
                // Course filter
                if ($request->filled('course_id')) {
                    $query->where('course_id', $request->course_id);
                }
                // Date range filter
                if ($request->filled('from') && $request->filled('to')) {
                    $query->whereBetween('registration_date', [$request->from, $request->to]);
                }
                // Village filter
                if ($request->filled('village')) {
                    $v = $request->village;
                    $query->whereHas('addresses', function($q) use ($v) {
                        $q->where('village', 'like', '%'.$v.'%');
                    });
                }
                // Global search
                if ($request->filled('search')) {
                    $searchTerm = $request->search;
                    $query->where(function($q) use ($searchTerm) {
                        $q->where('name', 'like', "%{$searchTerm}%")
                          ->orWhere('mobile', 'like', "%{$searchTerm}%")
                          ->orWhere('status', 'like', "%{$searchTerm}%")
                          ->orWhereHas('course', function($q) use ($searchTerm) {
                              $q->where('name', 'like', "%{$searchTerm}%");
                          })
                          ->orWhereHas('addresses', function($q) use ($searchTerm) {
                              $q->where('village', 'like', "%{$searchTerm}%")
                                ->orWhere('address', 'like', "%{$searchTerm}%");
                          });
                    });
                }
            })
            ->addColumn('course_name', function ($student) {
                return $student->course ? $student->course->name : '';
            })
            ->addColumn('villages_list', function ($student) {
                return $student->addresses->pluck('village')->filter()->implode(', ');
            })
            ->addColumn('addresses_list', function ($student) {
                return $student->addresses->pluck('address')->filter()->implode(', ');
            })
            ->addColumn('actions', function ($student) {
                return view('students.action_buttons', compact('student'))->render();
            })
            ->editColumn('status', function ($student) {
                $badge = match($student->status) {
                    'approved' => 'success',
                    'rejected' => 'danger',
                    default => 'warning'
                };
                $html = "<span class='badge bg-{$badge}'>{$student->status}</span>";
                if ($student->remark) {
                    $html .= "<br><small class='text-muted'>{$student->remark}</small>";
                }
                return $html;
            })
            ->editColumn('registration_date', function ($student) {
                return date('Y-m-d', strtotime($student->registration_date));
            })
            ->rawColumns(['status', 'actions'])
            ->make(true);
    }
}
