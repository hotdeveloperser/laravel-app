<?php

namespace App\Http\Controllers;

use App\Models\SupportRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupportController extends Controller
{
    
    public function index()
    {
        $requests = SupportRequest::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('support.index', compact('requests'));
    }

    public function create()
    {
        return view('support.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        SupportRequest::create([
            'user_id' => Auth::id(),
            'type' => $request->type,
            'title' => $request->title,
            'message' => $request->message,
            'status' => 'open',
        ]);

        return redirect()->route('support.index')
            ->with('success', 'Звернення відправлено ✅');
    }

    public function show($id)
    {
        $request = SupportRequest::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('support.show', compact('request'));
    }

    public function destroy($id)
    {
        $request = SupportRequest::where('user_id', Auth::id())
            ->findOrFail($id);

        $request->delete();

        return back()->with('success', 'Звернення видалено');
    }
}