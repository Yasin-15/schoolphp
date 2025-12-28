<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::latest()->paginate(10);
        return view('notifications.index', compact('notifications'));
    }

    public function create()
    {
        return view('notifications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:notice,event,holiday,alert',
            'target_audience' => 'required|in:all,teachers,students,parents',
        ]);

        Notification::create([
            'school_id' => auth()->user()->school_id,
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'target_audience' => $validated['target_audience'],
            'status' => 'sent', // For now, immediate sent
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('admin.notifications.index')->with('success', 'Notice sent successfully.');
    }

    public function edit(Notification $notification)
    {
        return view('notifications.edit', compact('notification'));
    }

    public function update(Request $request, Notification $notification)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:notice,event,holiday,alert',
            'target_audience' => 'required|in:all,teachers,students,parents',
        ]);

        $notification->update($validated);

        return redirect()->route('admin.notifications.index')->with('success', 'Notice updated successfully.');
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('admin.notifications.index')->with('success', 'Notice deleted successfully.');
    }
}
