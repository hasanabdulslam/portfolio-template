<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TerminalLine;
use Illuminate\Http\Request;

class TerminalLineController extends Controller
{
    public function index()
    {
        $lines = TerminalLine::orderBy('sort_order')->get();
        return view('admin.terminal.index', compact('lines'));
    }

    public function create()
    {
        return view('admin.terminal.create');
    }

    public function store(Request $request)
    {
        TerminalLine::create($this->validateData($request));
        return redirect()->route('admin.terminal.index')->with('status', 'Line added.');
    }

    public function edit(TerminalLine $terminal)
    {
        return view('admin.terminal.edit', ['line' => $terminal]);
    }

    public function update(Request $request, TerminalLine $terminal)
    {
        $terminal->update($this->validateData($request));
        return redirect()->route('admin.terminal.index')->with('status', 'Line updated.');
    }

    public function destroy(TerminalLine $terminal)
    {
        $terminal->delete();
        return redirect()->route('admin.terminal.index')->with('status', 'Line deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:cmd,output,comment,gap'],
            'content' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
        ]);
    }
}
