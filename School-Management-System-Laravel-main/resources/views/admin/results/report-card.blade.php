<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Card — {{ $student->name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #1a1a1a; }
        .page { width: 100%; padding: 30px; }
        .header { text-align: center; border-bottom: 3px double #1e40af; padding-bottom: 15px; margin-bottom: 20px; }
        .school-name { font-size: 22px; font-weight: bold; color: #1e40af; letter-spacing: 1px; }
        .report-title { font-size: 14px; color: #64748b; margin-top: 4px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table td { padding: 6px 10px; border: 1px solid #e2e8f0; }
        .info-table .label { background: #f8fafc; font-weight: bold; width: 30%; color: #475569; }
        .marks-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .marks-table th { background: #1e40af; color: white; padding: 8px 10px; text-align: center; font-size: 11px; }
        .marks-table td { padding: 7px 10px; border: 1px solid #e2e8f0; text-align: center; }
        .marks-table tr:nth-child(even) { background: #f8fafc; }
        .grade-badge { display: inline-block; padding: 2px 10px; border-radius: 20px; font-weight: bold; }
        .grade-A { background: #dcfce7; color: #166534; }
        .grade-B { background: #dbeafe; color: #1e40af; }
        .grade-C { background: #fef9c3; color: #854d0e; }
        .grade-F { background: #fee2e2; color: #991b1b; }
        .summary-box { background: #f0f9ff; border: 1px solid #bae6fd; border-radius: 8px; padding: 15px; margin-bottom: 20px; }
        .summary-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
        .overall-grade { font-size: 32px; font-weight: 900; color: #1e40af; }
        .footer { text-align: center; border-top: 1px solid #e2e8f0; padding-top: 12px; color: #94a3b8; font-size: 10px; }
        .signature-row { display: flex; justify-content: space-between; margin-top: 40px; padding-top: 10px; }
        .signature-line { border-top: 1px solid #334155; width: 150px; text-align: center; padding-top: 4px; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
<div class="page">
    <!-- Header -->
    <div class="header">
        <div class="school-name">SCHOOL MANAGEMENT SYSTEM</div>
        <div class="report-title">STUDENT REPORT CARD</div>
    </div>

    <!-- Student Info -->
    <table class="info-table">
        <tr>
            <td class="label">Student Name</td>
            <td>{{ $student->name }}</td>
            <td class="label">Roll Number</td>
            <td>{{ $student->roll_no }}</td>
        </tr>
        <tr>
            <td class="label">Class</td>
            <td>{{ $student->classRoom->full_name ?? 'N/A' }}</td>
            <td class="label">Exam</td>
            <td>{{ $exam->exam_name }}</td>
        </tr>
        <tr>
            <td class="label">Date of Birth</td>
            <td>{{ $student->dob->format('d M Y') }}</td>
            <td class="label">Exam Period</td>
            <td>{{ $exam->start_date->format('d M') }} — {{ $exam->end_date->format('d M Y') }}</td>
        </tr>
    </table>

    <!-- Marks Table -->
    <table class="marks-table">
        <thead>
            <tr>
                <th style="text-align:left; width:35%">Subject</th>
                <th>Marks Obtained</th>
                <th>Total Marks</th>
                <th>Percentage</th>
                <th>Grade</th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $result)
                @php $pct = round(($result->marks_obtained / $result->total_marks) * 100, 1); @endphp
                <tr>
                    <td style="text-align:left">{{ $result->subject->subject_name ?? 'N/A' }}</td>
                    <td>{{ $result->marks_obtained }}</td>
                    <td>{{ $result->total_marks }}</td>
                    <td>{{ $pct }}%</td>
                    <td>
                        <span class="grade-badge {{ in_array($result->grade, ['A+','A']) ? 'grade-A' : (in_array($result->grade, ['B','C']) ? 'grade-B' : ($result->grade == 'D' ? 'grade-C' : 'grade-F')) }}">
                            {{ $result->grade }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background:#e0f2fe; font-weight:bold">
                <td style="text-align:left">TOTAL</td>
                <td>{{ $totalObtained }}</td>
                <td>{{ $totalMax }}</td>
                <td>{{ $totalMax > 0 ? round(($totalObtained/$totalMax)*100,1) : 0 }}%</td>
                <td><span class="grade-badge grade-A">{{ $overallGrade }}</span></td>
            </tr>
        </tfoot>
    </table>

    <!-- Summary -->
    <div class="summary-box">
        <div style="display:flex; justify-content:space-between; align-items:center">
            <div>
                <div style="font-size:11px; color:#64748b; margin-bottom:4px">Overall Performance</div>
                <div style="font-size:14px; font-weight:bold; color:#1e40af">
                    {{ $totalObtained }} / {{ $totalMax }} Marks
                    ({{ $totalMax > 0 ? round(($totalObtained/$totalMax)*100,1) : 0 }}%)
                </div>
                @php $pct = $totalMax > 0 ? ($totalObtained/$totalMax)*100 : 0; @endphp
                <div style="margin-top:4px; font-size:11px; color:#475569">
                    Result: <strong>{{ $pct >= 50 ? 'PASS' : 'FAIL' }}</strong>
                </div>
            </div>
            <div style="text-align:center">
                <div style="font-size:10px; color:#64748b">Overall Grade</div>
                <div class="overall-grade">{{ $overallGrade }}</div>
            </div>
        </div>
    </div>

    <!-- Signatures -->
    <div class="signature-row">
        <div class="signature-line">Class Teacher</div>
        <div class="signature-line">Principal</div>
        <div class="signature-line">Parent / Guardian</div>
    </div>

    <div class="footer">
        <p>Printed on {{ date('d M Y, h:i A') }} &bull; School Management System</p>
    </div>
</div>
</body>
</html>
