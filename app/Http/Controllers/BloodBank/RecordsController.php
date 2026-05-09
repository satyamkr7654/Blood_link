<?php

namespace App\Http\Controllers\BloodBank;

use App\Http\Controllers\Controller;
use App\Models\BloodBank;
use App\Models\BloodBankRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class RecordsController extends Controller
{
    private const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];

    public function index(Request $request)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->first();
        if (!$bloodBank) {
            return redirect()->route('blood_bank.profile.create')
                ->with('error', 'Please complete your profile first.');
        }

        $type   = $request->input('type', 'all'); // donor | recipient | all
        $search = $request->input('search', '');

        $query = BloodBankRecord::where('blood_bank_id', $bloodBank->id)
            ->orderByDesc('date');

        if ($type !== 'all') {
            $query->where('record_type', $type);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('person_name', 'like', "%{$search}%")
                  ->orWhere('blood_group', 'like', "%{$search}%");
            });
        }

        $records = $query->paginate(20)->withQueryString();

        $donorCount     = BloodBankRecord::where('blood_bank_id', $bloodBank->id)->where('record_type', 'donor')->count();
        $recipientCount = BloodBankRecord::where('blood_bank_id', $bloodBank->id)->where('record_type', 'recipient')->count();

        $groups = self::BLOOD_GROUPS;

        return view('blood_bank.records.index', compact(
            'bloodBank', 'records', 'groups', 'type', 'search', 'donorCount', 'recipientCount'
        ));
    }

    public function store(Request $request)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();

        $request->validate([
            'record_type' => ['required', 'in:donor,recipient'],
            'person_name' => ['required', 'string', 'max:255'],
            'blood_group' => ['required', 'in:' . implode(',', self::BLOOD_GROUPS)],
            'units'       => ['required', 'integer', 'min:1', 'max:9999'],
            'date'        => ['required', 'date', 'before_or_equal:today'],
            'contact'     => ['nullable', 'string', 'max:50'],
            'notes'       => ['nullable', 'string', 'max:1000'],
        ]);

        BloodBankRecord::create([
            'blood_bank_id' => $bloodBank->id,
            'record_type'   => $request->input('record_type'),
            'person_name'   => $request->input('person_name'),
            'blood_group'   => $request->input('blood_group'),
            'units'         => $request->integer('units'),
            'date'          => $request->input('date'),
            'contact'       => $request->input('contact'),
            'notes'         => $request->input('notes'),
        ]);

        return back()->with('success', ucfirst($request->input('record_type')) . ' record added successfully!');
    }

    public function destroy($id)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();
        $record    = BloodBankRecord::where('blood_bank_id', $bloodBank->id)->findOrFail($id);
        $record->delete();
        return back()->with('success', 'Record deleted.');
    }

    public function pdf(Request $request)
    {
        $bloodBank = BloodBank::where('user_id', auth()->id())->firstOrFail();
        $type      = $request->input('type', 'all');

        $query = BloodBankRecord::where('blood_bank_id', $bloodBank->id)->orderByDesc('date');
        if ($type !== 'all') {
            $query->where('record_type', $type);
        }
        $records = $query->get();

        $pdf = Pdf::loadView('blood_bank.records.pdf', compact('bloodBank', 'records', 'type'))
            ->setPaper('a4', 'landscape');

        $filename = 'records-' . ($type === 'all' ? 'all' : $type) . '-' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }
}
