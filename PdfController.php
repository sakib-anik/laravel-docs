<?php

namespace App\Http\Controllers;

// use PDF;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class PdfController extends Controller
{
    public function generatePdf()
    {
        // // // Prevent download freeze
        // // if (ob_get_level()) {
        // //     ob_end_clean();
        // // }

        // $data = [
        //     'slNumber' => '2731',
        //     'date' => now()->format('d/m/Y'),
        //     'receivedFrom' => 'Dr. John Doe',
        //     'amount' => 'Five Thousand Taka Only',
        //     'participant' => 'Delegate',
        //     'tkAmount' => '5000'
        // ];
        
        // // $pdf = Pdf::loadView('receipt', $data)
        // //         ->setPaper('a4', 'portrait');

        // // $pdfName2 = 'receipt.pdf';
        // // $pdfPath2 = public_path('pdfs/receipts/' . $pdfName2);

        // // $pdf->save($pdfPath2);   // file saved successfully?

        // // return response()->download($pdfPath2)->deleteFileAfterSend(false);
        // $pdf = PDF::loadView('receipt', $data);
        // Storage::put('public/storage/users/users.pdf', $pdf->output());
        // return $pdf->download('users.pdf');
        // $pdf = PDF::loadHTML('<h1>Test PDF</h1>');
        // $filename = 'receipt_' . time() . '.pdf';
        // Storage::disk('public')->put('receipts/' . $filename, $pdf->output());
        
        // return redirect()->route('home')->with('success', 'PDF saved successfully');
        
        $pdf = PDF::loadHTML('<h1>Hello World</h1>');
        return $pdf->download('test.pdf');
        // return $pdf->stream('test.pdf');

        // Test 1: Can we create PDF?
    // try {
    //     $pdf = PDF::loadHTML('<h1>Test</h1>');
    //     echo "✓ PDF instance created<br>";
    // } catch (\Exception $e) {
    //     echo "✗ PDF creation failed: " . $e->getMessage() . "<br>";
    //     return;
    // }
    
    // // Test 2: Can we output?
    // try {
    //     $output = $pdf->output();
    //     echo "✓ PDF output generated (" . strlen($output) . " bytes)<br>";
    // } catch (\Exception $e) {
    //     echo "✗ PDF output failed: " . $e->getMessage() . "<br>";
    //     return;
    // }
    
    // // // Test 3: Try to force download
    // return response($output, 200, [
    //     'Content-Type' => 'application/pdf',
    //     'Content-Disposition' => 'attachment; filename="diagnose.pdf"'
    // ]);
    }

    public function downloadReceipt()
    {
        $data = [
            'slNumber' => '2731',
            'date' => now()->format('d/m/Y'),
            'receivedFrom' => 'Dr. John Doe',
            'amount' => 'Five Thousand Taka Only',
            'participant' => 'Delegate',
            'tkAmount' => '5000'
        ];

        
        return response()->download(public_path('storage/receipts/receipt_1764686763.pdf'));
        dd('hi');
    }


}
