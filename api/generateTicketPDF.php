<?php
require_once '../config/database.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $bookingId = $input['booking_id'] ?? null;
    
    if (!$bookingId) {
        throw new Exception('Booking ID is required');
    }
    
    $pdo = getDBConnection();
    
    // Get booking details with show and user information
    $stmt = $pdo->prepare("
        SELECT 
            b.id as booking_id,
            b.num_seats,
            b.selected_seats,
            b.total_amount,
            b.booking_date,
            b.status,
            s.title as show_title,
            s.genre,
            s.show_date,
            s.show_time,
            s.duration,
            s.price,
            u.username,
            u.email,
            u.full_name
        FROM bookings b
        JOIN shows s ON b.show_id = s.id
        JOIN users u ON b.user_id = u.id
        WHERE b.id = ?
    ");
    $stmt->execute([$bookingId]);
    $booking = $stmt->fetch();
    
    if (!$booking) {
        throw new Exception('Booking not found');
    }
    
    // Generate HTML ticket
    $html = generateTicketHTML($booking);
    
    // Generate filename
    $filename = 'Ticket_' . str_pad($booking['booking_id'], 6, '0', STR_PAD_LEFT) . '_' . date('Y-m-d') . '.html';
    
    // Save HTML file
    $filepath = '../tickets/' . $filename;
    
    // Create tickets directory if it doesn't exist
    if (!is_dir('../tickets')) {
        mkdir('../tickets', 0777, true);
    }
    
    file_put_contents($filepath, $html);
    
    echo json_encode([
        'success' => true,
        'file_url' => 'tickets/' . $filename,
        'filename' => $filename,
        'download_url' => 'downloadTicket.php?file=' . urlencode($filename),
        'message' => 'Ticket generated successfully'
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function generateTicketHTML($booking) {
    $seats = '';
    if (!empty($booking['selected_seats'])) {
        $seatArray = json_decode($booking['selected_seats'], true);
        if (is_array($seatArray) && !empty($seatArray)) {
            $seats = implode(', ', $seatArray);
        }
    }
    
    return '
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Theater Ticket - ' . htmlspecialchars($booking['show_title']) . '</title>
        <style>
            @media print {
                body { 
                    margin: 0; 
                    padding: 10px; 
                    background: white !important;
                }
                .no-print { display: none; }
                .ticket-container {
                    box-shadow: none !important;
                    border: 2px solid #333 !important;
                }
                .ticket-header {
                    background: #333 !important;
                    color: white !important;
                }
            }
            
            body {
                font-family: "Times New Roman", serif;
                margin: 0;
                padding: 20px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
            }
            
            .ticket-container {
                max-width: 800px;
                margin: 0 auto;
                background: white;
                border-radius: 15px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                overflow: hidden;
            }
            
            .ticket-header {
                background: linear-gradient(45deg, #667eea, #764ba2);
                color: white;
                padding: 30px;
                text-align: center;
            }
            
            .ticket-title {
                font-size: 28px;
                font-weight: bold;
                margin-bottom: 10px;
            }
            
            .ticket-subtitle {
                font-size: 18px;
                opacity: 0.9;
            }
            
            .ticket-content {
                padding: 30px;
            }
            
            .ticket-section {
                background: #f8f9fa;
                padding: 20px;
                margin: 15px 0;
                border-radius: 10px;
                border-left: 5px solid #667eea;
            }
            
            .ticket-label {
                font-weight: bold;
                color: #333;
                margin-bottom: 8px;
                font-size: 16px;
            }
            
            .ticket-value {
                color: #666;
                margin-bottom: 12px;
                font-size: 14px;
            }
            
            .seat-info {
                background: #e3f2fd;
                padding: 15px;
                border-radius: 8px;
                margin: 15px 0;
                border-left: 5px solid #2196f3;
            }
            
            .qr-placeholder {
                background: #ddd;
                width: 120px;
                height: 120px;
                display: inline-block;
                text-align: center;
                line-height: 120px;
                border-radius: 8px;
                color: #666;
                font-size: 12px;
                margin: 20px 0;
            }
            
            .footer {
                text-align: center;
                margin-top: 30px;
                padding: 25px;
                background: #f5f5f5;
                border-radius: 10px;
                font-size: 13px;
                color: #666;
            }
            
            .print-button {
                background: #667eea;
                color: white;
                border: none;
                padding: 12px 24px;
                border-radius: 8px;
                cursor: pointer;
                font-size: 16px;
                margin: 20px 0;
            }
            
            .print-button:hover {
                background: #5a6fd8;
            }
            
            .ticket-id {
                background: #333;
                color: white;
                padding: 10px;
                text-align: center;
                font-family: monospace;
                font-size: 18px;
                letter-spacing: 2px;
            }
        </style>
    </head>
    <body>
        <div class="ticket-container">
            <div class="ticket-header">
                <div class="ticket-title">🎭 TheaterPro</div>
                <div class="ticket-subtitle">Official Theater Ticket</div>
            </div>
            
            <div class="ticket-content">
                <div class="ticket-id">
                    TICKET #' . str_pad($booking['booking_id'], 6, '0', STR_PAD_LEFT) . '
                </div>
                
                <div class="ticket-section">
                    <div class="ticket-label">Show Information</div>
                    <div class="ticket-value"><strong>' . htmlspecialchars($booking['show_title']) . '</strong></div>
                    <div class="ticket-value">Genre: ' . htmlspecialchars($booking['genre']) . '</div>
                    <div class="ticket-value">Duration: ' . htmlspecialchars($booking['duration']) . ' minutes</div>
                </div>
                
                <div class="ticket-section">
                    <div class="ticket-label">Performance Details</div>
                    <div class="ticket-value">Date: ' . date('l, F j, Y', strtotime($booking['show_date'])) . '</div>
                    <div class="ticket-value">Time: ' . date('g:i A', strtotime($booking['show_time'])) . '</div>
                    <div class="ticket-value">Price per ticket: $' . number_format($booking['price'], 2) . '</div>
                </div>
                
                <div class="ticket-section">
                    <div class="ticket-label">Customer Information</div>
                    <div class="ticket-value">Name: ' . htmlspecialchars($booking['full_name'] ?: $booking['username']) . '</div>
                    <div class="ticket-value">Email: ' . htmlspecialchars($booking['email']) . '</div>
                </div>
                
                <div class="ticket-section">
                    <div class="ticket-label">Booking Details</div>
                    <div class="ticket-value">Booking ID: #' . str_pad($booking['booking_id'], 6, '0', STR_PAD_LEFT) . '</div>
                    <div class="ticket-value">Number of Tickets: ' . $booking['num_seats'] . '</div>
                    <div class="ticket-value">Total Amount: $' . number_format($booking['total_amount'], 2) . '</div>
                    <div class="ticket-value">Booking Date: ' . date('F j, Y g:i A', strtotime($booking['booking_date'])) . '</div>
                    <div class="ticket-value">Status: ' . ucfirst($booking['status']) . '</div>
                </div>';
    
    if ($seats) {
        $html .= '
                <div class="seat-info">
                    <div class="ticket-label">Assigned Seats</div>
                    <div class="ticket-value">' . $seats . '</div>
                </div>';
    }
    
    $html .= '
                <div style="text-align: center;">
                    <div class="qr-placeholder">QR Code<br>Placeholder</div>
                </div>
                
                <div class="footer">
                    <strong>Important Information:</strong><br>
                    • Please arrive 15 minutes before the show starts<br>
                    • No refunds or exchanges<br>
                    • Food and drinks are not allowed in the theater<br>
                    • Mobile phones must be turned off during the performance<br>
                    • This ticket is valid for one-time use only<br><br>
                    
                    <strong>TheaterPro</strong><br>
                    Contact: info@theaterpro.com | Phone: (555) 123-4567<br>
                    Thank you for choosing TheaterPro!
                </div>
                
                <div class="no-print" style="text-align: center;">
                    <button class="print-button" onclick="window.print()">🖨️ Print Ticket</button>
                    <button class="print-button" onclick="downloadTicket()">📥 Download PDF</button>
                    <button class="print-button" onclick="window.close()">❌ Close</button>
                </div>
                
                <script>
                    function downloadTicket() {
                        const downloadUrl = \'downloadTicket.php?file=' . urlencode($filename) . '\';
                        const link = document.createElement(\'a\');
                        link.href = downloadUrl;
                        link.download = \'' . str_replace('.html', '.pdf', $filename) . '\';
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                    }
                </script>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}
?>
