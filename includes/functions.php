<?php

function fetch_filtered_boarding_houses($conn, $filters = []) {
    $where = "WHERE 1=1";

    // 🔍 Search
    if (!empty($filters['search'])) {
        $search = $conn->real_escape_string(trim($filters['search']));
        $where .= " AND bh.bh_name LIKE '%$search%'";
    }

    $join_room_avail_check = false;
    if (!empty($filters['room_available'])) {
        // Only include boarding houses that have at least one available room
        $where .= " AND EXISTS (
            SELECT 1 FROM rooms r 
            WHERE r.bh_id = bh.bh_id 
            AND r.room_availability = 'available'
        )";
    }

    // 🧩 Amenities
    $amenities = ['wifi', 'water', 'washing_machine', 'electricity', 'aircon', 'fan', 'stove'];
    foreach ($amenities as $a) {
        if (!empty($filters[$a])) {
            $where .= " AND a.$a = 'yes'";
        }
    }

    // 📜 Permits
    $permits = ['business_permit', 'sanitary_permit', 'fis_permit'];
    foreach ($permits as $p) {
        if (!empty($filters[$p])) {
            $where .= " AND p.$p IS NOT NULL";
        }
    }

    // 💸 Price
    if (!empty($filters['min_price'])) {
        $min = (int)$filters['min_price'];
        $where .= " AND d.price_range >= $min";
    }
    if (!empty($filters['max_price'])) {
        $max = (int)$filters['max_price'];
        $where .= " AND d.price_range <= $max";
    }

    // 🏠 BH Types
    if (!empty($filters['bh_type']) && is_array($filters['bh_type'])) {
        $types = array_map(function($type) use ($conn) {
            return "'" . $conn->real_escape_string($type) . "'";
        }, $filters['bh_type']);
        $where .= " AND d.bh_type IN (" . implode(",", $types) . ")";
    }

    // Final SQL
    $sql = "
    SELECT 
        bh.bh_id, 
        bh.bh_name, 
        d.bh_type, 
        d.price_range,
        m.lat,
        m.lng,
        m.title AS marker_title,
        (SELECT image_blob FROM bh_images WHERE bh_images.bh_id = bh.bh_id LIMIT 1) AS sample_blob
    FROM boarding_house bh
    JOIN bh_details d ON d.bh_id = bh.bh_id
    LEFT JOIN bh_permits p ON p.bh_id = bh.bh_id
    LEFT JOIN amenities a  ON a.bh_id = bh.bh_id
    LEFT JOIN markers m    ON m.fk_bh_id = bh.bh_id
    $where
    ";

    $result = $conn->query($sql);
    $card_data = [];
    $markers = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $card_data[] = $row;
            if (!empty($row['lat']) && !empty($row['lng'])) {
                $markers[] = [
                    'lat' => $row['lat'],
                    'lng' => $row['lng'],
                    'title' => $row['marker_title'],
                    'fk_bh_id' => $row['bh_id'],
                ];
            }
        }
    } else {
        die("Query failed: " . $conn->error);
    }

    return ['cards' => $card_data, 'markers' => $markers];
}



?>