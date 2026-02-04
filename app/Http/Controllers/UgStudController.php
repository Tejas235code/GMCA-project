<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UgStud;
use Illuminate\Support\Facades\Auth;

class UgStudController extends Controller
{
    public function create()
    {
        return view('ug.form');
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/')->with('error', 'Login required');
        }

        // ✅ VALIDATION FIRST
        $request->validate([
            'name' => 'required|min:3|regex:/^[a-zA-Z ]+$/',
            'enrollment' => 'required|numeric',
            'mobile' => 'required|digits:10',
            'email' => 'required|email',
            'course' => 'required|min:2',
            'college' => 'required|min:3',
            'university' => 'required|min:3',
            'score_type' => 'required|in:CGPA,SPI,Percentage',
            'score' => 'required|numeric'
        ]);

        // ✅ CONDITIONAL SCORE VALIDATION
        if (in_array($request->score_type, ['CGPA', 'SPI'])) {
            if ($request->score < 0 || $request->score > 10) {
                return back()
                    ->withErrors(['score' => 'CGPA/SPI must be between 0 and 10'])
                    ->withInput();
            }
        }

        if ($request->score_type === 'Percentage') {
            if ($request->score < 0 || $request->score > 100) {
                return back()
                    ->withErrors(['score' => 'Percentage must be between 0 and 100'])
                    ->withInput();
            }
        }

        // ✅ INSERT AFTER VALIDATION
        UgStud::create([
            'user_id'    => Auth::id(),
            'name'       => $request->name,
            'enrollment' => $request->enrollment,
            'mobile'     => $request->mobile,
            'email'      => $request->email,
            'course'     => $request->course,
            'college'    => $request->college,
            'university' => $request->university,
            'score_type' => $request->score_type,
            'score'      => $request->score,
        ]);

        return redirect('/ug-list');
    }

    public function index()
    {
        $records = UgStud::where('user_id', Auth::id())
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('ug.list', compact('records'));
    }

    public function edit($id)
    {
        $record = UgStud::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('ug.edit', compact('record'));
    }

    public function update(Request $request, $id)
    {
        // ✅ VALIDATION FIRST
        $request->validate([
            'name' => 'required|min:3|regex:/^[a-zA-Z ]+$/',
            'enrollment' => 'required|numeric',
            'mobile' => 'required|digits:10',
            'email' => 'required|email',
            'course' => 'required|min:2',
            'college' => 'required|min:3',
            'university' => 'required|min:3',
            'score_type' => 'required|in:CGPA,SPI,Percentage',
            'score' => 'required|numeric'
        ]);

        if (in_array($request->score_type, ['CGPA', 'SPI'])) {
            if ($request->score < 0 || $request->score > 10) {
                return back()
                    ->withErrors(['score' => 'CGPA/SPI must be between 0 and 10'])
                    ->withInput();
            }
        }

        if ($request->score_type === 'Percentage') {
            if ($request->score < 0 || $request->score > 100) {
                return back()
                    ->withErrors(['score' => 'Percentage must be between 0 and 100'])
                    ->withInput();
            }
        }

        // ✅ UPDATE AFTER VALIDATION
        $record = UgStud::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $record->update([
            'name'       => $request->name,
            'enrollment' => $request->enrollment,
            'mobile'     => $request->mobile,
            'email'      => $request->email,
            'course'     => $request->course,
            'college'    => $request->college,
            'university' => $request->university,
            'score_type' => $request->score_type,
            'score'      => $request->score,
        ]);

        return redirect('/ug-list');
    }

    public function destroy($id)
    {
        UgStud::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect('/ug-list');
    }
}
