<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function approve(Student $student)
    {
        try {
            $student->update([
                'status' => 'approved',
                'remark' => null,
                'remark_at' => null
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Student approved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error approving student: ' . $e->getMessage()
            ], 422);
        }
    }

    public function reject(Request $request, Student $student)
    {
        try {
            $validated = $request->validate([
                'remark' => 'required|string|min:10'
            ]);

            $student->update([
                'status' => 'rejected',
                'remark' => $validated['remark'],
                'remark_at' => Carbon::now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Student rejected successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error rejecting student: ' . $e->getMessage()
            ], 422);
        }
    }
}
