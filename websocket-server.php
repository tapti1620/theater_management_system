<?php
require_once 'config/database.php';

// WebSocket server for realtime theater management system
class TheaterWebSocketServer {
    private $server;
    private $clients = [];
    private $rooms = [];
    private $pdo;
    
    public function __construct($host = 'localhost', $port = 8080) {
        $this->server = new WebSocket\Server($host, $port);
        $this->pdo = getDBConnection();
        echo "WebSocket server started on ws://{$host}:{$port}\n";
    }
    
    public function start() {
        $this->server->on('connection', function($connection) {
            echo "New client connected\n";
            
            $connection->on('message', function($message) use ($connection) {
                $this->handleMessage($connection, $message);
            });
            
            $connection->on('close', function() use ($connection) {
                $this->handleDisconnect($connection);
            });
        });
        
        $this->server->run();
    }
    
    private function handleMessage($connection, $message) {
        $data = json_decode($message, true);
        
        if (!$data || !isset($data['type'])) {
            return;
        }
        
        switch ($data['type']) {
            case 'join_room':
                $this->joinRoom($connection, $data);
                break;
            case 'leave_room':
                $this->leaveRoom($connection, $data);
                break;
            case 'seat_update':
                $this->handleSeatUpdate($connection, $data);
                break;
            case 'booking_update':
                $this->handleBookingUpdate($connection, $data);
                break;
            case 'show_update':
                $this->handleShowUpdate($connection, $data);
                break;
            case 'ping':
                $connection->send(json_encode(['type' => 'pong']));
                break;
        }
    }
    
    private function joinRoom($connection, $data) {
        $roomId = $data['room_id'] ?? 'general';
        $userId = $data['user_id'] ?? null;
        $userRole = $data['user_role'] ?? 'guest';
        
        if (!isset($this->rooms[$roomId])) {
            $this->rooms[$roomId] = [];
        }
        
        $this->rooms[$roomId][] = $connection;
        $this->clients[$connection->id] = [
            'room_id' => $roomId,
            'user_id' => $userId,
            'user_role' => $userRole
        ];
        
        // Send current room state
        $this->sendRoomState($roomId);
        
        echo "Client joined room: {$roomId}\n";
    }
    
    private function leaveRoom($connection, $data) {
        $roomId = $data['room_id'] ?? 'general';
        
        if (isset($this->rooms[$roomId])) {
            $this->rooms[$roomId] = array_filter($this->rooms[$roomId], function($client) use ($connection) {
                return $client !== $connection;
            });
        }
        
        if (isset($this->clients[$connection->id])) {
            unset($this->clients[$connection->id]);
        }
        
        echo "Client left room: {$roomId}\n";
    }
    
    private function handleSeatUpdate($connection, $data) {
        $showId = $data['show_id'] ?? null;
        $seatNumber = $data['seat_number'] ?? null;
        $action = $data['action'] ?? null; // 'select', 'deselect', 'book'
        
        if (!$showId || !$seatNumber || !$action) {
            return;
        }
        
        // Update seat status in database
        $this->updateSeatStatus($showId, $seatNumber, $action);
        
        // Broadcast to all clients in the show room
        $roomId = "show_{$showId}";
        $this->broadcastToRoom($roomId, [
            'type' => 'seat_update',
            'show_id' => $showId,
            'seat_number' => $seatNumber,
            'action' => $action,
            'timestamp' => time()
        ]);
    }
    
    private function handleBookingUpdate($connection, $data) {
        $bookingId = $data['booking_id'] ?? null;
        $status = $data['status'] ?? null;
        $showId = $data['show_id'] ?? null;
        
        if (!$bookingId || !$status) {
            return;
        }
        
        // Broadcast booking update to relevant rooms
        if ($showId) {
            $roomId = "show_{$showId}";
            $this->broadcastToRoom($roomId, [
                'type' => 'booking_update',
                'booking_id' => $bookingId,
                'status' => $status,
                'show_id' => $showId,
                'timestamp' => time()
            ]);
        }
        
        // Broadcast to admin room
        $this->broadcastToRoom('admin', [
            'type' => 'booking_update',
            'booking_id' => $bookingId,
            'status' => $status,
            'timestamp' => time()
        ]);
    }
    
    private function handleShowUpdate($connection, $data) {
        $showId = $data['show_id'] ?? null;
        $updateType = $data['update_type'] ?? null; // 'seats_updated', 'status_changed', 'price_changed'
        
        if (!$showId || !$updateType) {
            return;
        }
        
        // Broadcast to show room
        $roomId = "show_{$showId}";
        $this->broadcastToRoom($roomId, [
            'type' => 'show_update',
            'show_id' => $showId,
            'update_type' => $updateType,
            'timestamp' => time()
        ]);
        
        // Broadcast to general room for show list updates
        $this->broadcastToRoom('general', [
            'type' => 'show_update',
            'show_id' => $showId,
            'update_type' => $updateType,
            'timestamp' => time()
        ]);
    }
    
    private function updateSeatStatus($showId, $seatNumber, $action) {
        try {
            switch ($action) {
                case 'book':
                    // Mark seat as booked
                    $stmt = $this->pdo->prepare("
                        UPDATE shows 
                        SET seats_booked = seats_booked + 1 
                        WHERE id = ? AND seats_booked < seats_total
                    ");
                    $stmt->execute([$showId]);
                    break;
                    
                case 'release':
                    // Release seat (for temporary holds)
                    $stmt = $this->pdo->prepare("
                        UPDATE shows 
                        SET seats_booked = GREATEST(seats_booked - 1, 0) 
                        WHERE id = ?
                    ");
                    $stmt->execute([$showId]);
                    break;
            }
        } catch (Exception $e) {
            error_log("Error updating seat status: " . $e->getMessage());
        }
    }
    
    private function sendRoomState($roomId) {
        if (strpos($roomId, 'show_') === 0) {
            $showId = substr($roomId, 5);
            $this->sendShowState($showId);
        } elseif ($roomId === 'admin') {
            $this->sendAdminState();
        }
    }
    
    private function sendShowState($showId) {
        try {
            $stmt = $this->pdo->prepare("
                SELECT *, (seats_total - seats_booked) as seats_available 
                FROM shows 
                WHERE id = ?
            ");
            $stmt->execute([$showId]);
            $show = $stmt->fetch();
            
            if ($show) {
                $this->broadcastToRoom("show_{$showId}", [
                    'type' => 'show_state',
                    'show' => $show,
                    'timestamp' => time()
                ]);
            }
        } catch (Exception $e) {
            error_log("Error sending show state: " . $e->getMessage());
        }
    }
    
    private function sendAdminState() {
        try {
            // Get admin statistics
            $stats = $this->getAdminStats();
            
            $this->broadcastToRoom('admin', [
                'type' => 'admin_state',
                'stats' => $stats,
                'timestamp' => time()
            ]);
        } catch (Exception $e) {
            error_log("Error sending admin state: " . $e->getMessage());
        }
    }
    
    private function getAdminStats() {
        $stats = [];
        
        // Total users
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM users");
        $stmt->execute();
        $stats['total_users'] = $stmt->fetch()['count'];
        
        // Total bookings
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as count FROM bookings");
        $stmt->execute();
        $stats['total_bookings'] = $stmt->fetch()['count'];
        
        // Total revenue
        $stmt = $this->pdo->prepare("
            SELECT COALESCE(SUM(total_amount), 0) as total 
            FROM bookings 
            WHERE status = 'confirmed'
        ");
        $stmt->execute();
        $stats['total_revenue'] = $stmt->fetch()['total'];
        
        // Pending bookings
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count 
            FROM bookings 
            WHERE status = 'pending'
        ");
        $stmt->execute();
        $stats['pending_bookings'] = $stmt->fetch()['count'];
        
        return $stats;
    }
    
    private function broadcastToRoom($roomId, $message) {
        if (!isset($this->rooms[$roomId])) {
            return;
        }
        
        $messageJson = json_encode($message);
        
        foreach ($this->rooms[$roomId] as $client) {
            try {
                $client->send($messageJson);
            } catch (Exception $e) {
                error_log("Error sending message to client: " . $e->getMessage());
            }
        }
    }
    
    private function handleDisconnect($connection) {
        // Remove from all rooms
        foreach ($this->rooms as $roomId => $clients) {
            $this->rooms[$roomId] = array_filter($clients, function($client) use ($connection) {
                return $client !== $connection;
            });
        }
        
        // Remove from clients list
        if (isset($this->clients[$connection->id])) {
            unset($this->clients[$connection->id]);
        }
        
        echo "Client disconnected\n";
    }
}

// Start the WebSocket server
if (php_sapi_name() === 'cli') {
    $server = new TheaterWebSocketServer();
    $server->start();
} else {
    echo "This script should be run from command line\n";
    echo "Usage: php websocket-server.php\n";
}
?>


