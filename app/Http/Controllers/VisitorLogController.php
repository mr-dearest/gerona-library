<?php
//app\Http\Controllers\VisitorLogController.php
namespace App\Http\Controllers;

use App\Models\VisitorLog;
use App\Models\Patron;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\VisitorLogsExport;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class VisitorLogController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('role:Librarian', only: ['adminIndex', 'export']),
        ];
    }

    public function adminIndex(Request $request)
    {
        $query = VisitorLog::query();

        if ($request->input('history')) {
            $visitorLogs = $query->whereNotNull('time_out')->orderBy('time_in', 'desc')->paginate(15);
        } else {
            $visitorLogs = $query->whereNull('time_out')->orderBy('time_in', 'desc')->paginate(15);
        }

        return Inertia::render('Admin/Kiosk/Index', [
            'visitorLogs' => $visitorLogs,
            'isHistoryMode' => (bool) $request->input('history'),
        ]);
    }

    public function store(Request $request)
    {
        $patronId = null;
        $visitorName = null;
        $address = null;

        if ($request->filled('patron_id')) {
            $patron = Patron::find($request->patron_id);

            if (!$patron) {
                return redirect()->back()->withErrors(['patron_id' => 'Patron not found.']);
            }

            $request->validate(['purpose' => 'required|string|max:255']);

            $patronId = $patron->id;
            $visitorName = $patron->first_name . ' ' . $patron->last_name;
            $address = $patron->school ?? $patron->barangay;
        } else {
            $request->validate([
                'visitor_name' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'purpose' => 'required|string|max:255',
            ]);
            $visitorName = $request->visitor_name;
            $address = $request->address;
        }

        VisitorLog::create([
            'patron_id' => $patronId,
            'visitor_name' => $visitorName,
            'address' => $address,
            'purpose' => $request->purpose,
            'time_in' => now(),
        ]);

        return redirect()->back()->with('success', 'Welcome to the Library, ' . $visitorName . '!');
    }

    public function checkout(VisitorLog $visitorLog)
    {
        $visitorLog->update(['time_out' => now()]);
        return redirect()->back()->with('success', 'Time out logged successfully. Goodbye!');
    }

    public function export()
    {
        return Excel::download(new VisitorLogsExport, 'gerona_library_kiosk_logs.xlsx');
    }

    public function smartScan(Request $request)
    {
        $request->validate([
            'library_card_number' => 'required|string',
            'purpose' => 'nullable|string',
        ]);

        $cardNumber = strtoupper(trim($request->library_card_number));
        $patron = Patron::where('library_card_number', $cardNumber)->first();

        if (!$patron) {
            return back()->withErrors(['error' => 'Card not found. Please register or sign in as guest.']);
        }

        return DB::transaction(function () use ($request, $patron) {
            $activeLog = VisitorLog::where('patron_id', $patron->id)
                ->whereNull('time_out')
                ->lockForUpdate()
                ->first();

            if ($activeLog) {
                if ($activeLog->time_in && $activeLog->time_in->diffInSeconds(now()) < 5) {
                    return back()->with('success', "Welcome to the library, {$patron->first_name}!");
                }
                $activeLog->update(['time_out' => now()]);
                return back()->with('success', "Goodbye, {$patron->first_name}! You have been timed out.");
            } else {
                if (!$request->purpose) {
                    return back()->withErrors(['needs_purpose' => 'true']);
                }

                VisitorLog::create([
                    'patron_id' => $patron->id,
                    'visitor_name' => trim("{$patron->first_name} " . ($patron->middle_initial ? "{$patron->middle_initial}. " : "") . "{$patron->last_name} {$patron->suffix}"),
                    'address' => "Brgy. {$patron->barangay}, {$patron->municipality}",
                    'purpose' => $request->purpose,
                    'time_in' => now(),
                ]);
                return back()->with('success', "Welcome to the library, {$patron->first_name}!");
            }
        });
    }
}
