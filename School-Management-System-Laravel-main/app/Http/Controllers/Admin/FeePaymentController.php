<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Student;
use App\Models\ClassRoom;
use App\Http\Requests\StoreFeePaymentRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class FeePaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = FeePayment::with('student.classRoom', 'feeStructure');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('class_id')) {
            $query->whereHas('student', fn($q) => $q->where('class_id', $request->class_id));
        }

        $payments = $query->latest()->paginate(20)->withQueryString();
        $classes  = ClassRoom::orderBy('class_name')->get();
        return view('admin.fees.payments.index', compact('payments', 'classes'));
    }

    public function create(Request $request)
    {
        $students      = Student::where('status', 'active')->with('classRoom')->get();
        $feeStructures = FeeStructure::with('classRoom')->get();
        $selectedStudent = $request->filled('student_id')
            ? Student::find($request->student_id) : null;
        return view('admin.fees.payments.create', compact('students', 'feeStructures', 'selectedStudent'));
    }

    public function store(StoreFeePaymentRequest $request)
    {
        $data = $request->validated();
        $data['receipt_no'] = FeePayment::generateReceiptNo();

        FeePayment::create($data);
        return redirect()->route('admin.fee-payments.index')
                         ->with('success', 'Fee payment recorded successfully! Receipt No: ' . $data['receipt_no']);
    }

    public function destroy(FeePayment $feePayment)
    {
        $feePayment->delete();
        return redirect()->route('admin.fee-payments.index')
                         ->with('success', 'Payment record deleted successfully.');
    }

    /**
     * Fee Receipt PDF generate karo
     */
    public function receipt(FeePayment $feePayment)
    {
        $feePayment->load('student.classRoom', 'feeStructure.classRoom');
        $pdf = Pdf::loadView('admin.fees.receipt', compact('feePayment'))
                  ->setPaper('a5');
        return $pdf->download('receipt-' . $feePayment->receipt_no . '.pdf');
    }

    /**
     * Dues Report - jin students ne fee nahi di
     */
    public function duesReport(Request $request)
    {
        $classes  = ClassRoom::orderBy('class_name')->get();
        $duesList = collect();

        if ($request->filled('class_id')) {
            $students   = Student::where('class_id', $request->class_id)->where('status', 'active')->get();
            $structures = FeeStructure::where('class_id', $request->class_id)->get();

            foreach ($students as $student) {
                $paidIds = $student->feePayments()->where('status', 'paid')
                                   ->pluck('fee_structure_id')->toArray();
                $dues = $structures->whereNotIn('id', $paidIds);
                if ($dues->isNotEmpty()) {
                    $duesList->push(['student' => $student, 'dues' => $dues]);
                }
            }
        }

        return view('admin.fees.dues-report', compact('classes', 'duesList'));
    }

    /**
     * Bulk Fee Collection Page
     */
    public function bulkCollection(Request $request)
    {
        $classes = ClassRoom::orderBy('class_name')->get();
        $feeStructures = collect();
        $students = collect();
        $selectedClassId = $request->class_id;
        $selectedStructureId = $request->fee_structure_id;

        if ($selectedClassId) {
            $feeStructures = FeeStructure::where('class_id', $selectedClassId)->get();
        }

        if ($selectedClassId && $selectedStructureId) {
            $students = Student::where('class_id', $selectedClassId)
                ->where('status', 'active')
                ->with(['feePayments' => function ($query) use ($selectedStructureId) {
                    $query->where('fee_structure_id', $selectedStructureId);
                }])
                ->get();
        }

        return view('admin.fees.payments.bulk', compact('classes', 'feeStructures', 'students', 'selectedClassId', 'selectedStructureId'));
    }

    /**
     * Quick Update via AJAX for Bulk Collection
     */
    public function quickUpdate(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'status' => 'required|in:paid,unpaid,partial'
        ]);

        $student = Student::findOrFail($request->student_id);
        $feeStructure = FeeStructure::findOrFail($request->fee_structure_id);

        $payment = FeePayment::where('student_id', $student->id)
                             ->where('fee_structure_id', $feeStructure->id)
                             ->first();

        if ($request->status === 'unpaid') {
            if ($payment) {
                $payment->delete();
            }
            return response()->json(['success' => true, 'message' => 'Marked as Unpaid']);
        }

        if (!$payment) {
            $payment = new FeePayment();
            $payment->student_id = $student->id;
            $payment->fee_structure_id = $feeStructure->id;
            $payment->payment_date = date('Y-m-d');
            $payment->payment_method = 'cash';
            $payment->receipt_no = FeePayment::generateReceiptNo();
        }

        $payment->status = $request->status;
        $payment->amount_paid = ($request->status === 'paid') ? $feeStructure->amount : 0; // Or handle partial specifically
        $payment->save();

        return response()->json([
            'success' => true, 
            'message' => 'Status updated to ' . ucfirst($request->status),
            'receipt_no' => $payment->receipt_no
        ]);
    }
}
