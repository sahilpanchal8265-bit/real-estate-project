<?php

/* =========================================
   DATABASE CONNECTION
========================================= */

$conn = mysqli_connect(
    "localhost",
    "root",
    ""
);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}


/* =========================================
   CREATE DATABASE
========================================= */

$sql = "CREATE DATABASE IF NOT EXISTS user_system";

if (!mysqli_query($conn, $sql)) {
    die("Database creation failed: " . mysqli_error($conn));
}


/* =========================================
   SELECT DATABASE
========================================= */

if (!mysqli_select_db($conn, "user_system")) {
    die("Database selection failed: " . mysqli_error($conn));
}


/* =========================================
   USERS TABLE
========================================= */

$sql = "CREATE TABLE IF NOT EXISTS users (

    user_id INT AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(100) NOT NULL UNIQUE,

    mobile VARCHAR(15) NOT NULL UNIQUE,

    password VARCHAR(255) NOT NULL,

    signup_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP

    

) ENGINE=InnoDB";

if (!mysqli_query($conn, $sql)) {
    die(
        "Users table creation failed: "
        . mysqli_error($conn)
    );
}


/* =========================================
   USER PROFILES TABLE
   TIMEZONE REMOVED
========================================= */

/*
   Old user_profiles table may contain
   timezone_id and fk_profile_timezone.

   Therefore, remove the old table first
   and create a fresh table.
*/

$sql = "DROP TABLE IF EXISTS user_profiles";

if (!mysqli_query($conn, $sql)) {
    die(
        "Old User Profiles table removal failed: "
        . mysqli_error($conn)
    );
}


$sql = "CREATE TABLE user_profiles (

    profile_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL UNIQUE,

    image VARCHAR(255) DEFAULT NULL,

    bio TEXT DEFAULT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_profile_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB";

if (!mysqli_query($conn, $sql)) {
    die(
        "User Profiles table creation failed: "
        . mysqli_error($conn)
    );
}


/* =========================================
   LOGIN HISTORY TABLE
========================================= */

$sql = "CREATE TABLE IF NOT EXISTS user_login_history (

    login_history_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    login_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    logout_at DATETIME DEFAULT NULL,

    CONSTRAINT fk_login_history_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB";

if (!mysqli_query($conn, $sql)) {
    die(
        "Login History table creation failed: "
        . mysqli_error($conn)
    );
}


/* =========================================
   PROPERTY PURPOSE
========================================= */

$sql = "CREATE TABLE IF NOT EXISTS property_purpose (

    purpose_id INT AUTO_INCREMENT PRIMARY KEY,

    purpose_name VARCHAR(50) NOT NULL UNIQUE,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP

) ENGINE=InnoDB";

if (!mysqli_query($conn, $sql)) {
    die(
        "Property Purpose table creation failed: "
        . mysqli_error($conn)
    );
}


/* =========================================
   PROPERTIES
========================================= */

$sql = "CREATE TABLE IF NOT EXISTS properties (

    property_id INT AUTO_INCREMENT PRIMARY KEY,

    title VARCHAR(255) NOT NULL,

    purpose_id INT NOT NULL,

    user_id INT NOT NULL,

    status VARCHAR(50) NOT NULL DEFAULT 'active',

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_property_purpose
        FOREIGN KEY (purpose_id)
        REFERENCES property_purpose(purpose_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    CONSTRAINT fk_property_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB";

if (!mysqli_query($conn, $sql)) {
    die(
        "Properties table creation failed: "
        . mysqli_error($conn)
    );
}


/* =========================================
   PROPERTY SPECIFICATIONS
========================================= */

$sql = "CREATE TABLE IF NOT EXISTS property_specifications (

    specification_id INT AUTO_INCREMENT PRIMARY KEY,

    property_id INT NOT NULL,

    sq_ft DECIMAL(10,2) DEFAULT NULL,

    rera_number VARCHAR(100) DEFAULT NULL,

    bedrooms INT DEFAULT 0,

    bathrooms INT DEFAULT 0,

    room_sq_ft DECIMAL(10,2) DEFAULT NULL,

    balconies INT DEFAULT 0,

    floor_number INT DEFAULT NULL,

    total_floors INT DEFAULT NULL,

    parking_spaces INT DEFAULT 0,

    furnished_status VARCHAR(50) DEFAULT NULL,

    property_age INT DEFAULT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_specification_property
        FOREIGN KEY (property_id)
        REFERENCES properties(property_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB";

if (!mysqli_query($conn, $sql)) {
    die(
        "Property Specifications table creation failed: "
        . mysqli_error($conn)
    );
}


/* =========================================
   PROPERTY IMAGES
========================================= */

$sql = "CREATE TABLE IF NOT EXISTS property_images (

    image_id INT AUTO_INCREMENT PRIMARY KEY,

    property_id INT NOT NULL,

    image VARCHAR(255) NOT NULL,

    is_primary BOOLEAN DEFAULT FALSE,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_property_image
        FOREIGN KEY (property_id)
        REFERENCES properties(property_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB";

if (!mysqli_query($conn, $sql)) {
    die(
        "Property Images table creation failed: "
        . mysqli_error($conn)
    );
}


/* =========================================
   PROPERTY AMENITIES
========================================= */

$sql = "CREATE TABLE IF NOT EXISTS property_amenities (

    amenity_id INT AUTO_INCREMENT PRIMARY KEY,

    property_id INT NOT NULL,

    furniture BOOLEAN DEFAULT FALSE,

    garden BOOLEAN DEFAULT FALSE,

    parking BOOLEAN DEFAULT FALSE,

    swimming_pool BOOLEAN DEFAULT FALSE,

    lift BOOLEAN DEFAULT FALSE,

    security BOOLEAN DEFAULT FALSE,

    power_backup BOOLEAN DEFAULT FALSE,

    gym BOOLEAN DEFAULT FALSE,

    cctv BOOLEAN DEFAULT FALSE,

    wifi BOOLEAN DEFAULT FALSE,

    water_supply BOOLEAN DEFAULT FALSE,

    air_conditioning BOOLEAN DEFAULT FALSE,

    balcony BOOLEAN DEFAULT FALSE,

    fire_safety BOOLEAN DEFAULT FALSE,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_amenity_property
        FOREIGN KEY (property_id)
        REFERENCES properties(property_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB";

if (!mysqli_query($conn, $sql)) {
    die(
        "Property Amenities table creation failed: "
        . mysqli_error($conn)
    );
}


/* =========================================
   PROPERTY PRICES
========================================= */

$sql = "CREATE TABLE IF NOT EXISTS property_prices (

    price_id INT AUTO_INCREMENT PRIMARY KEY,

    property_id INT NOT NULL,

    area_sq_ft DECIMAL(10,2) NOT NULL,

    price_per_sq_ft DECIMAL(15,2) NOT NULL,

    total_price DECIMAL(18,2)
        GENERATED ALWAYS AS
        (area_sq_ft * price_per_sq_ft)
        STORED,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_price_property
        FOREIGN KEY (property_id)
        REFERENCES properties(property_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB";

if (!mysqli_query($conn, $sql)) {
    die(
        "Property Prices table creation failed: "
        . mysqli_error($conn)
    );
}
$sql = "CREATE TABLE IF NOT EXISTS property_bookings (

    booking_id INT AUTO_INCREMENT PRIMARY KEY,

    user_id INT NOT NULL,

    buyer_name VARCHAR(150) NOT NULL,

    buyer_email VARCHAR(150) NOT NULL,

    property_id INT NOT NULL,

    property_name VARCHAR(255) NOT NULL,

    booking_day VARCHAR(20) NOT NULL,

    booking_date DATE NOT NULL,

    booking_time TIME NOT NULL,

    booking_status ENUM(
        'pending',
        'confirmed',
        'cancelled',
        'completed'
    ) NOT NULL DEFAULT 'pending',

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_booking_user
        FOREIGN KEY (user_id)
        REFERENCES users(user_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_booking_property
        FOREIGN KEY (property_id)
        REFERENCES properties(property_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE

) ENGINE=InnoDB";

if (!mysqli_query($conn, $sql)) {
    die(
        "Pro perty Bookings table creation failed: "
        . mysqli_error($conn)
    );
}


/* =========================================
   SUCCESS MESSAGE
========================================= */

echo "
<!DOCTYPE html>
<html>
<head>
    <title>Database Setup</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .success-box {
            background: white;
            padding: 35px 45px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.10);
            text-align: center;
            max-width: 500px;
        }

        .icon {
            font-size: 50px;
            color: #22c55e;
            margin-bottom: 15px;
        }

        h2 {
            margin-bottom: 10px;
            color: #222;
        }

        p {
            color: #666;
            line-height: 1.6;
        }

        .highlight {
            color: #2563eb;
            font-weight: bold;
        }

    </style>
</head>

<body>

    <div class='success-box'>

        <div class='icon'>✓</div>

        <h2>Database Setup Successful</h2>

        <p>
            Database and all tables have been created successfully.
        </p>

        <p>
            <span class='highlight'>Timezone has been completely removed</span>
            from the user profile system.
        </p>

    </div>

</body>
</html>
";



/* =========================================
   REMOVE PROPERTY PURPOSE
========================================= */

// 1. Remove foreign key if it exists
$sql_query = "
ALTER TABLE properties
DROP FOREIGN KEY IF EXISTS fk_property_purpose
";

if (mysqli_query($conn, $sql_query)) {
    echo "Foreign key removed successfully or already not exists.<br>";
} else {
    echo "Foreign key Error: " . mysqli_error($conn) . "<br>";
}


// 2. Remove purpose_id column if it exists
$sql_query = "
ALTER TABLE properties
DROP COLUMN IF EXISTS purpose_id
";

if (mysqli_query($conn, $sql_query)) {
    echo "purpose_id removed successfully or already not exists.<br>";
} else {
    echo "purpose_id Error: " . mysqli_error($conn) . "<br>";
}


// 3. Remove property_purpose table if it exists
$sql_query = "DROP TABLE IF EXISTS property_purpose";

if (mysqli_query($conn, $sql_query)) {
    echo "property_purpose table removed successfully or already not exists.<br>";
} else {
    echo "Table Error: " . mysqli_error($conn) . "<br>";
}


/* =========================================
   ADD PURPOSE TO PROPERTIES TABLE
========================================= */

// Check whether purpose column already exists
$check_purpose = mysqli_query(
    $conn,
    "SHOW COLUMNS FROM properties LIKE 'purpose'"
);

if (mysqli_num_rows($check_purpose) == 0) {

    $sql_query = "
    ALTER TABLE properties
    ADD COLUMN purpose ENUM('rent', 'sale', 'lease')
    NOT NULL DEFAULT 'sale'
    AFTER title
    ";

    if (mysqli_query($conn, $sql_query)) {
        echo "Purpose column added successfully.<br>";
    } else {
        echo "Purpose Column Error: " . mysqli_error($conn) . "<br>";
    }

} else {
    echo "Purpose column already exists. Nothing to add.<br>";
}
?>
