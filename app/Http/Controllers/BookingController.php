<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Office;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;

class BookingController extends Controller
{
    /***
     * Display the dashboard page.
     * Shows all bookings and offices in the database.
     * */
    public function index(Request $request)
    {
        $query = Booking::with('office');

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('booked_by', 'like', "%{$searchTerm}%")
                    ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('office_filter') && $request->office_filter != '') {
            $query->where('office_id', $request->office_filter);
        }

        $bookings = $query->latest()->get();
        $offices = Office::all();
        $activeOffices = Office::count();

        return view('dashboard', compact('bookings', 'offices', 'activeOffices'));
    }

    /***
     * Store a new booking in the database.
     * Validates input then creates a new booking record.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booked_by' => 'required|string|max:255',
            'email' => 'required|email|unique:bookings,email',
            'contact_number' => 'required|string|max:20',
            'event_name' => 'required|string|max:255',
            'event_venue' => 'required|string|max:255',
            'booking_date' => 'required|date',
            'time_start' => 'required',
            'time_end' => 'required',
            'purpose_of_event' => 'required|string|max:500',
            'office_id' => 'required|exists:offices,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

         if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('booking-photos', 'public');
            $validated['photo'] = $photoPath;
        }

        Booking::create($validated);

        return redirect()->back()->with('success', 'Booking added successfully.');
    }
        
    

    /***
     * Update a booking in the database.
     * / * Validates input then updates an existing booking record.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'booked_by' => 'required|string|max:255',
            'email' => 'required|email|unique:bookings,email,' . $booking->id,
            'contact_number' => 'required|string|max:15',
            'event_name' => 'required|string|max:255',
            'event_venue' => 'required|string|max:255',
            'booking_date' => 'required|date',
            'time_start' => 'required',
            'time_end' => 'required',
            'purpose_of_event' => 'required|string|max:500',
            'office_id' => 'nullable|exists:offices,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]); 

        if ($request->hasFile('photo')) {
             if ($booking->photo) {
                Storage::disk('public')->delete($booking->photo);
            }
            $photoPath = $request->file('photo')->store('booking-photos', 'public');
            $validated['photo'] = $photoPath;
        }

        $booking->update($validated);

        return redirect()->back()->with('success', 'Booking updated successfully.');
    }


    /***
     * Delete a booking from the database.
     * Removes the specified booking record.
     */
    public function destroy(Booking $booking)
    {

        $booking->delete();
        return redirect()->back()->with('success', 'Booking successfully moved to trash.');
    }

    public function trash()
    {
        $bookings = Booking::onlyTrashed()->with('office')->latest('deleted_at')->get();
        $offices = Office::all();

        return view('trash', compact('bookings', 'offices'));
    }

    public function restore($id)
    {
        $booking = Booking::withTrashed()->findOrFail($id);
        $booking->restore();

        return redirect()->route('bookings.trash')->with('success', 'Booking restored successfully.');
    }

    public function export(Request $request)
    {
        $query = Booking::with('office');

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('booked_by', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }

        if ($request->filled('office_filter') && $request->office_filter != '') {
            $query->where('office_id', $request->office_filter);
        }

        $bookings = $query->latest()->get();

        $filename = 'bookings_export_' . date('Y-m-d_His') . '.pdf';

        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Bookings Export</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                    background-color: #f5f5f5;
                }
                .container {
                    max-width: 1200px;
                    margin: 0 auto;
                    background-color: white;
                    padding: 30px;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                h1 {
                    color: #333;
                    text-align: center;
                    margin-bottom: 10px;
                }
                .export-info {
                    text-align: center;
                    color: #666;
                    margin-bottom: 30px;
                    font-size: 14px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                }
                th {
                    background-color: #4472C4;
                    color: white;
                    padding: 12px;
                    text-align: left;
                    font-weight: bold;
                    border: 1px solid #2e5c9a;
                }
                td {
                    padding: 10px 12px;
                    border: 1px solid #ddd;
                }
                
                table {
                    table-layout: fixed;
                }

                td, th {
                    word-wrap: break-word;
                    font-size: 11px;
                }

                th, td {
                    padding: 6px;
                }

                tr:nth-child(even) {
                    background-color: #f9f9f9;
                }
                tr:hover {
                    background-color: #f0f0f0;
                }
                .footer {
                    margin-top: 20px;
                    padding: 15px;
                    background-color: #f0f0f0;
                    border-radius: 5px;
                    text-align: center;
                    font-weight: bold;
                    color: #333;
                }
                @media print {
                    body {
                        background-color: white;
                    }
                    .container {
                        box-shadow: none;
                    }
                }
            </style>
        </head>
        <body>
            <div class="container">
                <h1>Bookings Export Report</h1>
                <div class="export-info">
                    Exported on: ' . date('F d, Y \a\t h:i A') . '<br>
                    Total Records: ' . $bookings->count() . '
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact Number</th>
                            <th>Event Name</th>
                            <th>Event Venue</th>
                            <th>Booking Date</th>
                            <th>Time Start</th>
                            <th>Time End</th>
                            <th>Purpose of Event</th>
                            <th>Office</th>
                            <th>Created At</th>
                        </tr>
                    </thead>

                    <tbody>';

                $number = 1;
                foreach ($bookings as $booking) {
                    $html .= '<tr>
                    <td>' . $number++ . '</td>
                    <td>' . htmlspecialchars($booking->booked_by) . '</td>
                    <td>' . htmlspecialchars($booking->email) . '</td>
                    <td>' . htmlspecialchars($booking->contact_number) . '</td>
                    <td>' . htmlspecialchars($booking->event_name) . '</td>
                    <td>' . htmlspecialchars($booking->event_venue) . '</td>
                    <td>' . htmlspecialchars($booking->booking_date) . '</td>
                    <td>' . htmlspecialchars($booking->time_start) . '</td>
                    <td>' . htmlspecialchars($booking->time_end) . '</td>
                    <td>' . htmlspecialchars($booking->purpose_of_event) . '</td>
                    <td>' . htmlspecialchars($booking->office ? $booking->office->office_name : 'No Office') . '</td>
                    <td>' . $booking->created_at->format('Y-m-d H:i:s') . '</td>
                </tr>';
                }

                $html .= '</tbody>
                </table>

                <div class="footer">
                    Total Bookings: ' . $bookings->count() . '
                </div>
            </div>
        </body>
        </html>';

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return $dompdf->stream($filename, ['Attachment' => true]);
    }
}