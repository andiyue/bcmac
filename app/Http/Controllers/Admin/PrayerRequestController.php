<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PrayerRequest;
use Illuminate\Http\Request;

class PrayerRequestController extends Controller
{
    public function index()
    {
        $prayerRequests = PrayerRequest::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.prayer-requests.index', compact('prayerRequests'));
    }

    public function approve(Request $request, $id)
    {
        $prayerRequest = PrayerRequest::findOrFail($id);
        $prayerRequest->update(['is_approved' => true]);

        return redirect()->route('admin.prayer-requests')
            ->with('success', 'Prayer request approved!');
    }

    public function destroy(PrayerRequest $prayerRequest)
    {
        $prayerRequest->delete();

        return redirect()->route('admin.prayer-requests')
            ->with('success', 'Prayer request deleted!');
    }
}
