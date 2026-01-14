<?php
// hotel_utils.php
// SOLO funciones, NUNCA redirecciones

function tieneReservacionHotel($id_dueno, $pdo) {
    $stmt = $pdo->prepare("
        SELECT COUNT(*) 
        FROM reservacion_hotel
        WHERE id_dueno = :id_dueno
    ");
    $stmt->execute([':id_dueno' => $id_dueno]);
    return $stmt->fetchColumn() > 0;
}
