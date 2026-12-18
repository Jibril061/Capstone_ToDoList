<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
            'title.max' => 'Judul tugas maksimal 255 karakter.',
            'due_date.date' => 'Format tanggal deadline tidak valid.',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'due_date' => $request->due_date,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $task = Task::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('tasks.show', compact('task'));
    }

    public function edit(string $id)
    {
        $task = Task::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
            'title.max' => 'Judul tugas maksimal 255 karakter.',
            'due_date.date' => 'Format tanggal deadline tidak valid.',
        ]);

        $task = Task::where('user_id', auth()->id())
            ->findOrFail($id);

        $task->update(
            $request->only('title', 'description', 'due_date')
        );

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $task = Task::where('user_id', auth()->id())
            ->findOrFail($id);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    public function toggleStatus(string $id)
    {
        $task = Task::where('user_id', auth()->id())
            ->findOrFail($id);

        $task->update([
            'is_completed' => !$task->is_completed,
        ]);

        $message = $task->is_completed
            ? 'Tugas berhasil ditandai selesai.'
            : 'Tugas berhasil ditandai belum selesai.';

        return redirect()->back()
            ->with('success', $message);
    }
}
