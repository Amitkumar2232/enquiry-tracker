<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function page()
    {
        return view('index');
    }

    public function index(Request $request)
    {
        $query = Enquiry::query();

        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', '%' . $term . '%')
                    ->orWhere('email', 'like', '%' . $term . '%');
            });
        }

        $enquiries = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'enquiries' => $enquiries,
            'stats' => $this->getStats(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:enquiries,email',
            'phone' => 'required|string|max:15',
            'message' => 'required|string',
        ]);

        $enquiry = Enquiry::create(array_merge($data, ['status' => 'New']));

        return response()->json([
            'enquiry' => $enquiry,
            'stats' => $this->getStats(),
        ], 201);
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        if ($request->has('status') && count($request->all()) === 1) {
            $request->validate([
                'status' => 'required|in:New,Contacted,Closed',
            ]);

            $enquiry->update(['status' => $request->status]);

            return response()->json([
                'enquiry' => $enquiry,
                'stats' => $this->getStats(),
            ]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('enquiries', 'email')->ignore($enquiry->id)],
            'phone' => 'required|string|max:15',
            'message' => 'required|string',
            'status' => 'sometimes|in:New,Contacted,Closed',
        ]);

        $enquiry->update($data);

        return response()->json([
            'enquiry' => $enquiry,
            'stats' => $this->getStats(),
        ]);
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return response()->json([
            'message' => 'Enquiry deleted successfully',
            'stats' => $this->getStats(),
        ]);
    }

    public function export(Request $request)
    {
        $query = Enquiry::query();

        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $term = $request->search;
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', '%' . $term . '%')
                    ->orWhere('email', 'like', '%' . $term . '%');
            });
        }

        $rows = $query->orderBy('created_at', 'desc')->get();

        $filename = 'enquiries_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Email', 'Phone', 'Message', 'Status', 'Received']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->name,
                    $row->email,
                    $row->phone,
                    $row->message,
                    $row->status,
                    $row->created_at->format('Y-m-d'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function getStats()
    {
        return [
            'new' => Enquiry::where('status', 'New')->count(),
            'contacted' => Enquiry::where('status', 'Contacted')->count(),
            'closed' => Enquiry::where('status', 'Closed')->count(),
        ];
    }
}
