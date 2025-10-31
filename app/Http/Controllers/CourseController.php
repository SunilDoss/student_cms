<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::orderBy('name')->get();
        return view('courses.index', compact('courses'));
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|min:3|unique:courses,name',
                'duration' => 'required|string|min:3',
                'fees' => 'required|numeric|min:0',
                'is_active' => 'nullable|boolean'
            ], [
                'name.required' => 'Course name is required',
                'name.min' => 'Course name must be at least 3 characters',
                'name.unique' => 'This course name already exists',
                'duration.required' => 'Duration is required',
                'duration.min' => 'Duration must be at least 3 characters',
                'fees.required' => 'Fees amount is required',
                'fees.numeric' => 'Fees must be a number',
                'fees.min' => 'Fees cannot be negative'
            ]);

            $validated['is_active'] = $request->has('is_active');
            $course = Course::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Course created successfully',
                'course' => $course
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, Course $course)
    {
        try {
            $validated = $request->validate([
                'name' => ['required', 'string', 'min:3', Rule::unique('courses')->ignore($course->id)],
                'duration' => 'required|string|min:3',
                'fees' => 'required|numeric|min:0',
                'is_active' => 'nullable|boolean'
            ], [
                'name.required' => 'Course name is required',
                'name.min' => 'Course name must be at least 3 characters',
                'name.unique' => 'This course name already exists',
                'duration.required' => 'Duration is required',
                'duration.min' => 'Duration must be at least 3 characters',
                'fees.required' => 'Fees amount is required',
                'fees.numeric' => 'Fees must be a number',
                'fees.min' => 'Fees cannot be negative'
            ]);

            $validated['is_active'] = $request->has('is_active');
            $course->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Course updated successfully',
                'course' => $course
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Course $course)
    {
        try {
            $course->delete();
            return response()->json([
                'success' => true,
                'message' => 'Course deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting course: ' . $e->getMessage()
            ], 422);
        }
    }

    // AJAX: get course details
    public function details(Course $course)
    {
        return response()->json($course);
    }
}
